<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Models\TreasuryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class PurchaseController extends Controller
{
    private function getTreasuryBalance()
    {
        $totalDeposits = TreasuryTransaction::where('type', 'deposit')->sum('amount');
        $totalWithdraws = TreasuryTransaction::where('type', 'withdraw')->sum('amount');
        return $totalDeposits - $totalWithdraws;
    }

    public function index()
    {
        $purchases = Purchase::with('supplier')->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        return view('purchases.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
        ]);

        $data['invoice_number'] = 'PUR-' . str_pad(Purchase::max('id') + 1, 5, '0', STR_PAD_LEFT);
        $data['status'] = 'pending';

        $purchase = Purchase::create($data);

        return redirect()->route('purchases.show', $purchase)->with('success', 'تم إنشاء الفاتورة بنجاح، أضف التفاصيل الآن');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'items.warehouse']);
        return view('purchases.show', compact('purchase'));
    }

    public function addItem(Request $request, Purchase $purchase)
    {
        if ($purchase->status !== 'pending') {
            return redirect()->route('purchases.show', $purchase)->with('error', 'لا يمكن إضافة منتجات لفاتورة مكتملة');
        }

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $data['purchase_id'] = $purchase->id;
        PurchaseItem::create($data);

        $purchase->total_amount = $purchase->items()->sum(\DB::raw('quantity * price'));
        $purchase->save();

        return redirect()->route('purchases.show', $purchase)->with('success', 'تم إضافة المنتج للفاتورة');
    }

    public function updateItem(Request $request, Purchase $purchase, PurchaseItem $item)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        $item->update($data);

        $purchase->total_amount = $purchase->items()->sum(\DB::raw('quantity * price'));
        $purchase->save();

        return response()->json([
            'success' => true,
            'total' => $purchase->total_amount
        ]);
    }

    public function deleteItem(Purchase $purchase, PurchaseItem $item)
    {
        if ($purchase->status !== 'pending') {
            return redirect()->route('purchases.show', $purchase)->with('error', 'لا يمكن حذف منتجات من فاتورة مكتملة');
        }

        $item->delete();

        $purchase->total_amount = $purchase->items()->sum(\DB::raw('quantity * price'));
        $purchase->save();

        return redirect()->route('purchases.show', $purchase)->with('success', 'تم حذف المنتج من الفاتورة');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', 'تم حذف الفاتورة');
    }

    public function close(Purchase $purchase)
    {
        if ($purchase->status !== 'pending') {
            return redirect()->back()->with('error', 'الفاتورة مغلقة بالفعل');
        }

        if ($purchase->total_amount > $this->getTreasuryBalance()) {
            return redirect()->back()->with('danger', '⚠️ لا يمكن تقفيل الفاتورة: الرصيد الحالي لا يكفي');
        }

        foreach ($purchase->items as $item) {
            $warehouseProduct = WarehouseProduct::firstOrCreate(
                ['warehouse_id' => $item->warehouse_id, 'product_id' => $item->product_id],
                ['quantity' => 0, 'price' => 0]
            );

            $warehouseProduct->increment('quantity', $item->quantity);
            $warehouseProduct->price = $item->price;
            $warehouseProduct->save();
        }

        $purchase->update(['status' => 'completed']);

        TreasuryTransaction::create([
            'date' => now()->toDateString(),
            'type' => 'withdraw',
            'amount' => $purchase->total_amount,
            'related_id' => $purchase->id,
            'related_type' => Purchase::class,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('purchases.index')->with('success', '✅ تم تقفيل الفاتورة وتحديث المخزون وتسجيل الحركة في الخزنة');
    }

    public function reopen(Purchase $purchase)
    {
        if ($purchase->status === 'completed') {
            $purchase->update(['status' => 'pending']);
        }

        return redirect()->route('purchases.show', $purchase)->with('success', 'تم إعادة فتح الفاتورة');
    }

    public function products(Request $request)
    {
        $search = $request->get('q');
        $branchId = $request->get('branch_id');
        $page = $request->get('page', 1);
        $perPage = 10;

        $query = Product::query();

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'results' => $products->map(fn($product) => [
                'id' => $product->id,
                'text' => $product->name . ' (كود: ' . $product->code . ')',
                'price' => $product->price,
                'quantity' => $product->quantity,
            ]),
            'pagination' => ['more' => $products->hasMorePages()],
        ]);
    }

    public function suppliers(Request $request)
    {
        $search = $request->input('q');
        $page = $request->input('page', 1);
        $perPage = 10;

        $query = Supplier::query();
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $suppliers = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'results' => $suppliers->items(),
            'pagination' => ['more' => $suppliers->hasMorePages()],
        ]);
    }

    public function warehouses(Request $request)
    {
        $search = $request->input('q');
        $page = $request->input('page', 1);
        $perPage = 10;

        $query = Warehouse::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $warehouses = $query->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'results' => $warehouses->items(),
            'pagination' => ['more' => $warehouses->hasMorePages()],
        ]);
    }

    public function print(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product', 'items.warehouse']);
        $html = view('purchases.print', compact('purchase'))->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);
        return $mpdf->Output('purchase-' . $purchase->invoice_number . '.pdf', 'D'); // D = Download
    }
}

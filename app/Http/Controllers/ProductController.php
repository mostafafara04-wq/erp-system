<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Department;
use App\Models\Warehouse;
use App\Models\StockTransfer;
use App\Models\WarehouseProduct;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $branchId = auth()->user()->branch_id;

        $query = Product::with('department')
            ->where('branch_id', $branchId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $products = $query->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('products.create', compact('departments'));
    }

    private function getWarehouseProduct($branchId, $productId = null)
    {
        $warehouse = Warehouse::where('branch_id', $branchId)->first();
        if (!$warehouse) {
            return [null, null];
        }

        $warehouseProduct = null;
        if ($productId) {
            $warehouseProduct = WarehouseProduct::where('warehouse_id', $warehouse->id)
                ->where('product_id', $productId)
                ->first();
        }

        return [$warehouse, $warehouseProduct];
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:products,code',
            'price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'department_id' => 'required|exists:departments,id',
        ]);

        $branchId = auth()->user()->branch_id;
        [$warehouse, $warehouseProduct] = $this->getWarehouseProduct($branchId);

        if (!$warehouse) {
            return back()->withErrors(['warehouse' => 'لا يوجد مخزن مرتبط بهذا الفرع']);
        }

        $data['branch_id'] = $branchId;
        $product = Product::create($data);

        [$warehouse, $warehouseProduct] = $this->getWarehouseProduct($branchId, $product->id);

        if (!$warehouseProduct) {
            return back()->withErrors(['product' => 'المنتج غير متوفر في المخزن الخاص بهذا الفرع']);
        }

        if ($data['quantity'] > $warehouseProduct->quantity) {
            return back()->withErrors(['quantity' => 'الكمية أكبر من المتاح في المخزن']);
        }

        $warehouseProduct->decrement('quantity', $data['quantity']);

        return redirect()->route('products.index')->with('success', 'تم إضافة المنتج وخصم الكمية من المخزن');
    }

    public function edit(Product $product)
    {
        $departments = Department::all();
        return view('products.edit', compact('product', 'departments'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:products,code,' . $product->id,
            'price' => 'nullable|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'department_id' => 'required|exists:departments,id',
        ]);

        $branchId = auth()->user()->branch_id;
        [$warehouse, $warehouseProduct] = $this->getWarehouseProduct($branchId, $product->id);

        if (!$warehouse) {
            return redirect()->back()->with('danger', 'لا يوجد مخزن مرتبط بهذا الفرع');
        }

        if ($product->branch_id !== $branchId) {
            return redirect()->back()->with('danger', 'لا يمكنك تعديل منتج غير تابع لفرعك');
        }

        if (!$warehouseProduct) {
            return redirect()->back()->with('danger', 'المنتج غير متوفر في المخزن الخاص بهذا الفرع');
        }

        $oldQuantity = $product->quantity ?? 0;
        $newQuantity = $data['quantity'] ?? 0;
        $diff = $newQuantity - $oldQuantity;

        if ($diff > 0) {
            if ($diff > $warehouseProduct->quantity) {
                return redirect()->back()->with('danger', 'الكمية المطلوبة أكبر من المتاح في المخزن');
            }
            $warehouseProduct->decrement('quantity', $diff);

            StockTransfer::create([
                'from_warehouse_id' => $warehouse->id,
                'to_branch_id' => $branchId,
                'product_id' => $product->id,
                'quantity' => $diff,
                'user_id' => auth()->id(),
                'created_at' => now(),
            ]);
        } elseif ($diff < 0) {
            $warehouseProduct->increment('quantity', abs($diff));

            StockTransfer::create([
                'from_warehouse_id' => $warehouse->id,
                'to_branch_id' => $branchId,
                'product_id' => $product->id,
                'quantity' => abs($diff),
                'user_id' => auth()->id(),
                'created_at' => now(),
            ]);
        }

        $data['branch_id'] = $branchId;
        $product->update($data);

        return redirect()->route('products.index')->with('success', 'تم تعديل المنتج وتحديث الكمية في المخزن وتسجيل العملية');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'تم حذف المنتج بنجاح');
    }

    public function details(Product $product)
    {
        $lastPurchasePrice = WarehouseProduct::where('product_id', $product->id)
            ->orderByDesc('updated_at')
            ->value('price') ?? 0;

        return view('products.details', compact('product', 'lastPurchasePrice'));
    }

    public function products(Request $request)
    {
        $search = $request->get('q');
        $branchId = $request->get('branch_id');

        $products = Product::query()
            ->where('branch_id', $branchId)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();

        return response()->json($products->map(function ($product) {
            return [
                'id' => $product->id,
                'text' => $product->name . ' (كود: ' . $product->code . ')',
                'price' => $product->price,
                'quantity' => $product->quantity,
            ];
        }));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Branch;
use App\Models\SalesInvoice;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['branch', 'items.product'])->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('branch', function ($branchQuery) use ($search) {
                        $branchQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::all();
        $branches = Branch::all();
        return view('orders.create', compact('products', 'branches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'products' => 'required|array|min:1',
            'products.*' => 'required|integer|min:1',
        ], [
            'products.required' => 'يجب اختيار منتجات للطلبية.',
            'products.min' => 'يجب أن تحتوي الطلبية على منتج واحد على الأقل.',
            'products.*.min' => 'الكمية لكل منتج يجب أن تكون أكبر من صفر.',
        ]);

        $order = Order::create([
            'branch_id' => $request->branch_id,
            'status' => 'pending',
        ]);

        foreach ($request->products as $productId => $quantity) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity_requested' => $quantity,
            ]);
        }

        return redirect()->route('orders.index')->with('success', 'تم إنشاء الطلبية بنجاح');
    }

    private function buildInvoiceProducts($invoices)
    {
        $invoiceProducts = [];
        foreach ($invoices as $invoice) {
            foreach ($invoice->items as $item) {
                $invoiceProducts[$item->product_id] =
                    ($invoiceProducts[$item->product_id] ?? 0) + $item->quantity;
            }
        }
        return $invoiceProducts;
    }

    private function validateOrderItems($order, $invoiceProducts)
    {
        $errors = [];
        foreach ($order->items as $orderItem) {
            $available = $invoiceProducts[$orderItem->product_id] ?? 0;
            if ($available < $orderItem->quantity_requested) {
                $errors[] = 'المنتج ' . $orderItem->product->name .
                    ' المطلوب (' . $orderItem->quantity_requested . ') ' .
                    'المتوفر (' . $available . ')';
            }
        }
        return $errors;
    }

    public function approvePage(Order $order)
    {
        $invoices = SalesInvoice::with('items.product')
            ->where('order_id', $order->id)
            ->get();

        return view('orders.approve', compact('order', 'invoices'));
    }

    public function approve(Request $request, $orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);

        $request->validate([
            'invoice_ids' => 'nullable|array',
        ]);

        $selectedInvoices = collect();
        if ($request->filled('invoice_ids')) {
            $selectedInvoices = SalesInvoice::with('items')
                ->whereIn('id', $request->invoice_ids)
                ->get();
        }

        $linkedInvoices = SalesInvoice::with('items')
            ->where('order_id', $order->id)
            ->get();

        $invoices = $selectedInvoices->merge($linkedInvoices);

        foreach ($invoices as $invoice) {
            if ($invoice->order_id !== $order->id) {
                $invoice->update(['order_id' => $order->id]);
            }
        }

        $invoiceProducts = $this->buildInvoiceProducts($invoices);
        $errors = $this->validateOrderItems($order, $invoiceProducts);

        if (!empty($errors)) {
            return redirect()->back()->with('danger', implode('<br>', $errors));
        }

        $order->status = 'completed';
        $order->save();

        return redirect()->route('orders.index')->with('success', 'تم اعتماد الطلبية بنجاح');
    }

    public function show($id)
    {
        $order = Order::with('items.product', 'branch')->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function ordersSearch(Request $request)
    {
        $search = $request->get('q');

        $orders = Order::query()
            ->where('status', 'pending')
            ->when($search, function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('branch', function ($branchQuery) use ($search) {
                        $branchQuery->where('name', 'like', "%{$search}%");
                    });
            })
            ->limit(10)
            ->get();

        return response()->json(
            $orders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'text' => 'طلبية #' . $order->id . ' - الفرع: ' . ($order->branch->name ?? '-'),
                ];
            })
        );
    }
}

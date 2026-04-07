<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use App\Models\SalesInvoiceItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\TreasuryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;

class SalesInvoiceController extends Controller
{
    public function index()
    {
        $branchId = auth()->user()->branch_id;

        $invoices = SalesInvoice::with(['customer', 'user'])
            ->where('branch_id', $branchId)
            ->orderByDesc('invoice_date')
            ->get();

        return view('sales_invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('branch_id', auth()->user()->branch_id)->get();

        return view('sales_invoices.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'order_id' => 'nullable|exists:orders,id',
        ]);

        $branchId = auth()->user()->branch_id;

        $invoice = SalesInvoice::create([
            'customer_id' => $data['customer_id'],
            'user_id' => auth()->id(),
            'branch_id' => $branchId,
            'invoice_date' => $data['invoice_date'],
            'order_id' => $request->order_id,
            'total' => 0,
        ]);

        $total = 0;

        foreach ($data['items'] as $item) {
            $product = Product::where('id', $item['product_id'])
                ->where('branch_id', $branchId)
                ->first();

            if (!$product) {
                return redirect()->back()->with('danger', 'المنتج غير موجود في هذا الفرع');
            }

            if ($item['quantity'] > $product->quantity) {
                return redirect()->back()->with('danger', 'الكمية المطلوبة للمنتج "' . $product->name . '" أكبر من الكمية المتاحة في المخزن (' . $product->quantity . ')');
            }

            $subtotal = $item['quantity'] * $item['price'];
            $total += $subtotal;

            SalesInvoiceItem::create([
                'sales_invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $subtotal,
            ]);

            $product->decrement('quantity', $item['quantity']);
        }

        $invoice->update(['total' => $total]);

        TreasuryTransaction::create([
            'date' => $invoice->invoice_date,
            'type' => 'deposit',
            'amount' => $invoice->total,
            'related_id' => $invoice->id,
            'related_type' => SalesInvoice::class,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('sales-invoices.index')->with('success', 'تم إنشاء الفاتورة بنجاح وتم تسجيل الحركة في الخزنة');
    }

    public function show(SalesInvoice $salesInvoice)
    {
        if ($salesInvoice->branch_id !== auth()->user()->branch_id) {
            abort(403, 'غير مسموح بعرض هذه الفاتورة');
        }

        return view('sales_invoices.show', compact('salesInvoice'));
    }

    public function destroy(SalesInvoice $salesInvoice)
    {
        if ($salesInvoice->branch_id !== auth()->user()->branch_id) {
            abort(403, 'غير مسموح بحذف هذه الفاتورة');
        }

        $salesInvoice->delete();

        return redirect()->route('sales-invoices.index')->with('success', 'تم حذف الفاتورة بنجاح');
    }

    public function print($id)
    {
        $invoice = SalesInvoice::with(['customer', 'items.product'])->findOrFail($id);

        $html = view('sales_invoices.pdf', compact('invoice'))->render();

        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);
        return $mpdf->Output("invoice-{$invoice->id}.pdf", 'I');
    }

    public function salesInvoices(Request $request)
    {
        $branchId = $request->get('branch_id');
        $search = $request->get('q');

        $invoices = SalesInvoice::query()
            ->where('branch_id', $branchId)
            ->whereNull('order_id')
            ->when($search, fn($q) => $q->where('id', 'like', "%{$search}%"))
            ->limit(10)
            ->get();

        return response()->json(
            $invoices->map(fn($invoice) => [
                'id' => $invoice->id,
                'text' => 'فاتورة #' . $invoice->id . ' - بتاريخ ' . $invoice->invoice_date,
            ])
        );
    }

    public function details($id)
    {
        $invoice = SalesInvoice::with('items.product')->findOrFail($id);

        $html = view('partials.invoice_details', compact('invoice'))->render();

        return response()->json(['html' => $html]);
    }
}

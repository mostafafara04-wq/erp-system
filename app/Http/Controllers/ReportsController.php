<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
class ReportsController extends Controller
{
    public function reports()
    {
        return view('reports.reports');
    }

    public function warehouseStock(Request $request)
    {
        $warehouseId = $request->input('warehouseId');
        $from = $request->input('from');
        $to = $request->input('to');

        $query = DB::table('products')
            ->join('departments', 'products.department_id', '=', 'departments.id')
            ->where('departments.warehouse_id', $warehouseId)
            ->select('products.code', 'products.name', 'products.quantity');

        // لو فيه فترة زمنية نفلتر بيها
        if ($from && $to) {
            $query->whereBetween('products.created_at', [$from, $to]);
        }

        $products = $query->get();

        return response()->json($products);
    }
    public function suppliers(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $suppliers = Supplier::select('suppliers.id', 'suppliers.name', 'suppliers.phone')
            ->leftJoin('purchases', 'suppliers.id', '=', 'purchases.supplier_id')
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('purchases.purchase_date', [$from, $to]);
            })
            ->selectRaw('COALESCE(SUM(purchases.total_amount),0) as total_invoices')
            ->groupBy('suppliers.id', 'suppliers.name', 'suppliers.phone')
            ->get();

        return response()->json($suppliers);
    }
    public function customers(Request $request)
    {
        $query = Customer::query()
            ->select('id', 'name', 'phone')
            ->with([
                'salesInvoices' => function ($q) use ($request) {
                    if ($request->filled('date_from')) {
                        $q->whereDate('date', '>=', $request->date_from);
                    }
                    if ($request->filled('date_to')) {
                        $q->whereDate('date', '<=', $request->date_to);
                    }
                }
            ]);

        if ($request->input('all') === "all") {
            $customers = $query->get();

        } elseif ($request->filled('customer_id')) {
            $customers = $query->where('id', $request->customer_id)->get();
        } else {
            $customers = collect();
        }


        $data = $customers->map(function ($customer) {
            $total = $customer->salesInvoices ? $customer->salesInvoices->sum('total') : 0;
            return [
                'name' => $customer->name,
                'phone' => $customer->phone,
                'total' => $total,
            ];
        });

        return response()->json($data); // Array مباشر زي الموردين
    }

}

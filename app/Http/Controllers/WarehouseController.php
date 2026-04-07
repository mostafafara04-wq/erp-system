<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use App\Models\Branch;
use App\Models\Product;
use App\Models\StockTransfer;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $query = Warehouse::with('branch');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $warehouses = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $branches = Branch::orderBy('id', 'asc')->get();

        return view('warehouses.index', compact('warehouses', 'branches'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'active' => 'required|in:on,off',
            'branch_id' => 'required|exists:branches,id',
        ]);

        Warehouse::create($data);

        return redirect()->route('warehouses.index')->with('success', 'تم إضافة المخزن بنجاح');
    }

    public function update(Request $request, Warehouse $warehouse)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'active' => 'required|in:on,off',
            'branch_id' => 'required|exists:branches,id', // ✅ تصحيح هنا
        ]);

        $warehouse->update($data);

        return redirect()->route('warehouses.index')->with('success', 'تم تحديث بيانات المخزن');
    }

    public function destroy(Warehouse $warehouse)
    {
        $warehouse->delete();
        return redirect()->route('warehouses.index')->with('success', 'تم حذف المخزن');
    }

    public function transfers(Request $request)
    {
        $warehouses = Warehouse::all();

        $query = StockTransfer::with(['warehouse', 'branch', 'product', 'user'])
            ->orderByDesc('created_at');

        if ($request->filled('warehouse_id')) {
            $query->where('from_warehouse_id', $request->warehouse_id);
        }

        $transfers = $query->paginate(15)->withQueryString();

        return view('warehouses.stock-transfers', compact('transfers', 'warehouses'));
    }

    public function show($id)
    {
        $warehouse = Warehouse::with(['warehouseProducts.product'])->findOrFail($id);
        return view('warehouses.show', compact('warehouse'));
    }



    public function warehouses(Request $request)
    {
        $search = $request->get('q');
        $query = Warehouse::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $warehouses = $query->orderBy('id')
            ->limit(10)
            ->get();

        return response()->json($warehouses->map(function ($warehouse) {
            return [
                'id' => $warehouse->id,
                'text' => $warehouse->name,
            ];
        }));
    }

    public function warehouseProducts($id)
    {
        $products = Product::whereHas('department', function ($q) use ($id) {
            $q->where('warehouse_id', $id);
        })->get();

        return response()->json($products->map(function ($product) {
            return [
                'id' => $product->id,
                'code' => $product->code,
                'name' => $product->name,
                'quantity' => $product->quantity,
            ];
        }));
    }
}

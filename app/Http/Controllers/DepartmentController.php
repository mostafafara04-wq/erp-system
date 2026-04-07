<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::with('warehouse');

        // ✅ البحث على اسم القسم أو اسم المخزن
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('warehouse', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // ✅ استخدام pagination مع query string
        $departments = $query->orderByDesc('id')->paginate(10)->withQueryString();

        // ✅ جلب المخازن مرة واحدة
        $warehouses = Warehouse::all();

        return view('departments.index', compact('departments', 'warehouses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        Department::create($data);

        return redirect()->route('departments.index')->with('success', 'تم إضافة القسم بنجاح');
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        $department->update($data);

        return redirect()->route('departments.index')->with('success', 'تم تعديل القسم بنجاح');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'تم حذف القسم بنجاح');
    }
}

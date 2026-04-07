<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        // ✅ eager load workSchedule + pagination
        $employees = Employee::with('workSchedule')
            ->orderByDesc('id')
            ->paginate(10);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $schedules = WorkSchedule::all();
        return view('employees.create', compact('schedules'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'salary' => 'required|numeric',
            'work_schedule_id' => 'nullable|exists:work_schedules,id',
        ]);

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'تم إضافة الموظف بنجاح');
    }

    public function edit(Employee $employee)
    {
        $schedules = WorkSchedule::all();
        return view('employees.edit', compact('employee', 'schedules'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'salary' => 'required|numeric',
            'work_schedule_id' => 'nullable|exists:work_schedules,id',
        ]);

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'تم تحديث بيانات الموظف بنجاح');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'تم حذف الموظف بنجاح');
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        $employees = Employee::query()
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%");
            })
            ->select('id', 'name', 'phone')
            ->limit(10)
            ->get();

        return response()->json($employees->map(function ($employee) {
            return [
                'id' => $employee->id,
                'text' => $employee->name . ' - ' . $employee->phone,
            ];
        }));
    }
}

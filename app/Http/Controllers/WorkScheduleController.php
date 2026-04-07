<?php

namespace App\Http\Controllers;

use App\Models\WorkSchedule;
use Illuminate\Http\Request;

class WorkScheduleController extends Controller
{
    // عرض كل جداول الدوام
    public function index()
    {
        $schedules = WorkSchedule::orderByDesc('id')->paginate(10);
        return view('work-schedules.index', compact('schedules'));
    }

    // عرض فورم إضافة جدول جديد
    public function create()
    {
        return view('work-schedules.create');
    }

    // حفظ جدول جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'work_hours' => 'required|integer|min:1',
            'work_days_per_month' => 'required|integer|min:1|max:31',
            'overtime_rate' => 'required|numeric|min:0',
            'late_penalty_rate' => 'required|numeric|min:0',
        ]);

        WorkSchedule::create($data);

        return redirect()->route('work-schedules.index')->with('success', 'تم إضافة جدول الدوام بنجاح');
    }

    // عرض جدول معين
    public function show(WorkSchedule $workSchedule)
    {
        return view('work-schedules.show', compact('workSchedule'));
    }

    // عرض فورم تعديل جدول
    public function edit(WorkSchedule $workSchedule)
    {
        return view('work-schedules.edit', compact('workSchedule'));
    }

    // تحديث جدول
    public function update(Request $request, WorkSchedule $workSchedule)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'work_hours' => 'required|integer|min:1',
            'work_days_per_month' => 'required|integer|min:1|max:31',
            'overtime_rate' => 'required|numeric|min:0',
            'late_penalty_rate' => 'required|numeric|min:0',
        ]);

        $workSchedule->update($data);

        return redirect()->route('work-schedules.index')->with('success', 'تم تحديث جدول الدوام بنجاح');
    }

    // حذف جدول
    public function destroy(WorkSchedule $workSchedule)
    {
        $workSchedule->delete();
        return redirect()->route('work-schedules.index')->with('success', 'تم حذف جدول الدوام بنجاح');
    }
}

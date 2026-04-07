<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // عرض كل سجلات الحضور
    public function index()
    {
        // ✅ eager load employee + workSchedule
        $attendances = Attendance::with(['employee.workSchedule'])
            ->orderBy('date', 'desc')
            ->get();

        return view('attendances.index', compact('attendances'));
    }

    // عرض فورم تسجيل حضور جديد
    public function create()
    {
        $employees = Employee::with('workSchedule')->get();
        return view('attendances.create', compact('employees'));
    }

    // حفظ سجل حضور جديد
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        Attendance::create([
            'employee_id' => $employee->id,
            'date' => now()->toDateString(),
            'check_in' => now()->toTimeString(),
            'check_out' => null,
            'worked_hours' => 0,
            'overtime_hours' => 0,
            'late_minutes' => 0,
        ]);

        return redirect()->route('attendances.index')->with('success', 'تم تسجيل الحضور بنجاح');
    }

    public function edit(Attendance $attendance)
    {
        $employees = Employee::with('workSchedule')->get();
        return view('attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'required',
            'check_out' => 'nullable|after:check_in',
        ]);

        $employee = Employee::with('workSchedule')->findOrFail($request->employee_id);

        $checkIn = Carbon::parse($request->date . ' ' . $request->check_in);
        $workedHours = 0;
        $overtimeHours = 0;
        $lateMinutes = 0;

        if ($request->check_out) {
            $checkOut = Carbon::parse($request->date . ' ' . $request->check_out);
            if ($checkOut->lt($checkIn)) {
                $checkOut->addDay();
            }

            $workedHours = round($checkOut->diffInMinutes($checkIn) / 60, 2);

            if ($employee->workSchedule && $workedHours > $employee->workSchedule->work_hours) {
                $overtimeHours = $workedHours - $employee->workSchedule->work_hours;
            }
        }

        if ($employee->workSchedule) {
            $scheduleStart = Carbon::parse($request->date . ' ' . $employee->workSchedule->start_time);
            if ($checkIn->gt($scheduleStart)) {
                $lateMinutes = $checkIn->diffInMinutes($scheduleStart);
            }
        }

        $attendance->update([
            'employee_id' => $employee->id,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'worked_hours' => $workedHours,
            'overtime_hours' => $overtimeHours,
            'late_minutes' => $lateMinutes,
        ]);

        return redirect()->route('attendances.index')->with('success', 'تم تحديث سجل الحضور بنجاح');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'تم حذف سجل الحضور بنجاح');
    }

    public function checkoutForm()
    {
        return view('attendances.checkout');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
        ]);

        $employee = Employee::with('workSchedule')->findOrFail($request->employee_id);

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereNull('check_out')
            ->orderBy('date', 'desc')
            ->first();

        if (!$attendance) {
            return redirect()->back()->with('danger', 'لا يوجد حضور مسجل بدون انصراف لهذا الموظف');
        }

        $checkIn = Carbon::parse($attendance->date . ' ' . $attendance->check_in);
        $checkOut = Carbon::now();

        if ($checkOut->lt($checkIn)) {
            $checkOut->addDay();
        }

        $workedHours = round($checkOut->diffInMinutes($checkIn) / 60, 2);

        $overtimeHours = 0;
        $lateMinutes = 0;

        if ($employee->workSchedule) {
            $scheduledHours = $employee->workSchedule->work_hours;
            if ($workedHours > $scheduledHours) {
                $overtimeHours = $workedHours - $scheduledHours;
            }

            $scheduleStart = Carbon::parse($attendance->date . ' ' . $employee->workSchedule->start_time);
            if ($checkIn->gt($scheduleStart)) {
                $lateMinutes = $checkIn->diffInMinutes($scheduleStart);
            }
        }

        $attendance->update([
            'check_out' => $checkOut->toTimeString(),
            'worked_hours' => $workedHours,
            'overtime_hours' => $overtimeHours,
            'late_minutes' => $lateMinutes,
        ]);

        return redirect()->route('attendances.index')->with('success', 'تم تسجيل الانصراف بنجاح');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeeSalary;
use App\Models\EmployeeReward;
use App\Models\EmployeePenalty;
use App\Models\EmployeeLoan;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PayrollsExport;
use App\Models\TreasuryTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $query = Payroll::with('employee');

        if ($request->filled('month')) {
            $month = Carbon::parse($request->month);
            $query->whereMonth('start_date', $month->month)
                ->whereYear('start_date', $month->year);
        } else {
            $query->whereMonth('start_date', Carbon::now()->month)
                ->whereYear('start_date', Carbon::now()->year);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ✅ Cache النتائج لتسريع الأداء
        $cacheKey = 'payrolls_' . md5(json_encode($request->all()));
        $payrolls = Cache::remember($cacheKey, 60, function () use ($query) {
            return $query->get();
        });

        $employees = Employee::all();

        if ($request->get('action') === 'export') {
            return Excel::download(new PayrollsExport($request->all()), 'payrolls.xlsx');
        }

        return view('payrolls.index', compact('payrolls', 'employees'));
    }

    public function generateMonthlyPayroll()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // ✅ Eager load كل الموظفين مع الـ workSchedule
        $employees = Employee::with('workSchedule')->get();

        // ✅ استعلام واحد لكل الحضور
        $attendances = Attendance::whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get()
            ->groupBy('employee_id');

        // ✅ استعلام واحد لكل المكافآت
        $rewards = EmployeeReward::whereBetween('date', [$startOfMonth, $endOfMonth])
            ->selectRaw('employee_id, SUM(amount) as total')
            ->groupBy('employee_id')
            ->pluck('total', 'employee_id');

        // ✅ استعلام واحد لكل الجزاءات
        $penalties = EmployeePenalty::whereBetween('date', [$startOfMonth, $endOfMonth])
            ->selectRaw('employee_id, SUM(amount) as total')
            ->groupBy('employee_id')
            ->pluck('total', 'employee_id');

        foreach ($employees as $employee) {
            $empAttendances = $attendances->get($employee->id, collect());

            $workedHours = $empAttendances->sum('worked_hours');
            $overtimeHours = $empAttendances->sum('overtime_hours');
            $lateMinutes = $empAttendances->sum('late_minutes');

            $overtimeRate = $employee->workSchedule->overtime_rate ?? 0;
            $lateRate = $employee->workSchedule->late_penalty_rate ?? 0;
            $baseSalary = $employee->salary ?? 0;

            $daysPassed = Carbon::now()->day;
            $workDays = $empAttendances->count();
            $absentDays = max($daysPassed - $workDays, 0);

            $dailyRate = $employee->workSchedule->work_days_per_month > 0
                ? $baseSalary / $employee->workSchedule->work_days_per_month
                : 0;

            $overtimeAmount = $overtimeHours * $overtimeRate;
            $lateDeduction = ($lateMinutes / 60) * $lateRate;
            $absenceDeduction = $absentDays * $dailyRate;

            // ✅ خصومات السلف (ممكن تتحسن بكاش أو استعلام واحد)
            $loanDeduction = EmployeeLoan::where('employee_id', $employee->id)
                ->whereIn('status', ['pending', 'partial'])
                ->sum('installment_amount');

            $empRewards = $rewards[$employee->id] ?? 0;
            $empPenalties = $penalties[$employee->id] ?? 0;

            $grossSalary = $baseSalary + $overtimeAmount + $empRewards;
            $totalDeductions = $lateDeduction + $absenceDeduction + $loanDeduction + $empPenalties;
            $netSalary = $grossSalary - $totalDeductions;

            Payroll::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'start_date' => $startOfMonth->format('Y-m-d'),
                    'end_date' => $endOfMonth->format('Y-m-d'),
                ],
                [
                    'work_days' => $workDays,
                    'absent_days' => $absentDays,
                    'worked_hours' => $workedHours,
                    'overtime_hours' => $overtimeHours,
                    'late_minutes' => $lateMinutes,
                    'basic_salary' => $baseSalary,
                    'overtime_amount' => $overtimeAmount,
                    'late_deduction' => $lateDeduction,
                    'absence_deduction' => $absenceDeduction,
                    'loan_deduction' => $loanDeduction,
                    'reward_amount' => $empRewards,
                    'penalty_amount' => $empPenalties,
                    'net_salary' => $netSalary,
                ]
            );
        }

        return redirect()->route('payrolls.index')->with('success', '✅ تم إنشاء تقرير المرتبات الشهري بنجاح');
    }
}

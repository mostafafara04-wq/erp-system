<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WorkSchedule;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\EmployeeLoan;
use App\Models\EmployeeReward;
use App\Models\EmployeePenalty;
use Carbon\Carbon;

class GeneratePayrolls extends Command
{
    protected $signature = 'payrolls:generate';
    protected $description = 'تجميع المرتبات الشهرية لكل الموظفين مع خصم السلف';

    public function handle()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $employees = Employee::with('workSchedule')->get();

        foreach ($employees as $employee) {
            // الحضور والغياب
            $attendances = Attendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
                ->get();

            $workedHours = $attendances->sum('worked_hours');
            $overtimeHours = $attendances->sum('overtime_hours');
            $lateMinutes = $attendances->sum('late_minutes');

            $overtimeRate = $employee->workSchedule->overtime_rate ?? 0;
            $lateRate = $employee->workSchedule->late_penalty_rate ?? 0;
            $baseSalary = $employee->salary ?? 0;

            $daysPassed = Carbon::now()->day;
            $workDays = $attendances->count();
            $absentDays = max($daysPassed - $workDays, 0);

            $dailyRate = $employee->workSchedule->work_days_per_month > 0
                ? $baseSalary / $employee->workSchedule->work_days_per_month
                : 0;

            // إضافات وخصومات أساسية
            $overtimeAmount = $overtimeHours * $overtimeRate;
            $lateDeduction = ($lateMinutes / 60) * $lateRate;
            $absenceDeduction = $absentDays * $dailyRate;

            // السلف
            $loanDeduction = 0;
            $loans = EmployeeLoan::where('employee_id', $employee->id)
                ->whereIn('status', ['pending', 'partial'])
                ->get();

            foreach ($loans as $loan) {
                if ($loan->deduction_plan === 'one_time') {
                    $loanDeduction += $loan->amount;
                    $loan->update([
                        'paid_back_amount' => $loan->amount,
                        'status' => 'settled',
                    ]);
                } elseif ($loan->deduction_plan === 'installments') {
                    $installmentsPaid = $loan->installment_amount > 0
                        ? floor($loan->paid_back_amount / $loan->installment_amount)
                        : 0;

                    if ($installmentsPaid < $loan->installment_count) {
                        if ($loan->installment_frequency === 'weekly') {
                            $loanDeduction += $loan->installment_amount;
                            $newPaid = $loan->paid_back_amount + $loan->installment_amount;
                            $loan->update([
                                'paid_back_amount' => $newPaid,
                                'status' => $newPaid >= $loan->amount ? 'settled' : 'partial',
                            ]);
                        } elseif ($loan->installment_frequency === 'monthly') {
                            $lastPaymentMonth = $loan->updated_at ? Carbon::parse($loan->updated_at)->month : null;
                            $currentMonth = Carbon::now()->month;

                            if ($lastPaymentMonth !== $currentMonth) {
                                $loanDeduction += $loan->installment_amount;
                                $newPaid = $loan->paid_back_amount + $loan->installment_amount;
                                $loan->update([
                                    'paid_back_amount' => $newPaid,
                                    'status' => $newPaid >= $loan->amount ? 'settled' : 'partial',
                                ]);
                            }
                        }
                    } else {
                        $loan->update(['status' => 'settled']);
                    }
                }
            }

            // المكافآت والجزاءات
            $rewards = EmployeeReward::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->sum('amount');

            $penalties = EmployeePenalty::where('employee_id', $employee->id)
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->sum('amount');

            // المرتب النهائي
            $grossSalary = $baseSalary + $overtimeAmount + $rewards;
            $totalDeductions = -$lateDeduction + $absenceDeduction + $loanDeduction + $penalties;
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
                    'reward_amount' => $rewards,
                    'penalty_amount' => $penalties,
                    'net_salary' => $netSalary,
                ]
            );
        }

        $this->info('✅ تم تجميع المرتبات مع خصم السلف وإضافة المكافآت والجزاءات بنجاح');
    }
}

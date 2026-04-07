<?php
namespace App\Exports;

use App\Models\Payroll;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PayrollsExport implements FromCollection, WithHeadings
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Payroll::with('employee');

        if (!empty($this->filters['month'])) {
            $month = Carbon::parse($this->filters['month']);
            $query->whereMonth('start_date', $month->month)
                ->whereYear('start_date', $month->year);
        }

        if (!empty($this->filters['employee_id'])) {
            $query->where('employee_id', $this->filters['employee_id']);
        }

        $payrolls = $query->get();

        $data = $payrolls->map(function ($payroll) {
            return [
                'الموظف' => $payroll->employee->name,
                'الشهر' => Carbon::parse($payroll->start_date)->format('F Y'),
                'الراتب الأساسي' => $payroll->basic_salary,
                'أوفر تايم' => $payroll->overtime_amount,
                'المكافآت' => $payroll->reward_amount,
                'الجزاءات' => $payroll->penalty_amount,
                'السلف' => $payroll->loan_deduction,
                'التأخير' => $payroll->late_deduction,
                'الغياب' => $payroll->absence_deduction,
                'الصافي' => $payroll->net_salary,
            ];
        });

        $totals = [
            'الموظف' => 'إجمالي المرتبات',
            'الشهر' => '',
            'الراتب الأساسي' => '',
            'أوفر تايم' => '',
            'المكافآت' => '',
            'الجزاءات' => '',
            'السلف' => '',
            'التأخير' => '',
            'الغياب' => '',
            'الصافي' => $payrolls->sum('net_salary'),
        ];

        return $data->push($totals);
    }

    public function headings(): array
    {
        return [
            'الموظف',
            'الشهر',
            'الراتب الأساسي',
            'أوفر تايم',
            'المكافآت',
            'الجزاءات',
            'السلف',
            'التأخير',
            'الغياب',
            'الصافي',
        ];
    }
}

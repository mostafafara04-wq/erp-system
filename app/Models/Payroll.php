<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'work_days',
        'absent_days',
        'worked_hours',
        'overtime_hours',
        'late_minutes',
        'basic_salary',
        'overtime_amount',
        'late_deduction',
        'absence_deduction',
        'net_salary',
        'loan_deduction',
        'reward_amount',
        'penalty_amount',
        'status',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
    public function employeeLoans()
    {
        return $this->hasMany(EmployeeLoan::class, 'employee_id', 'employee_id');
    }
    public function rewards()
    {
        return $this->hasMany(EmployeeReward::class);
    }

    public function penalties()
    {
        return $this->hasMany(EmployeePenalty::class);
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeSalary extends Model
{
    use HasFactory;

    protected $table = 'employee_salaries';

    protected $fillable = [
        'employee_id',
        'payroll_id',
        'amount',
        'month',
        'paid_at',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }
      public function treasuryTransactions()
    {
        return $this->morphMany(TreasuryTransaction::class, 'related');
    }

}

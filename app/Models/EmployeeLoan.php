<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLoan extends Model
{
    use HasFactory;

    protected $table = 'employee_loans';

    protected $fillable = [
        'employee_id',
        'amount',
        'month',
        'status',
        'deduction_plan',
        'paid_back_amount',
        'installment_amount',
        'installment_count',
        'installment_frequency',

    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
      public function treasuryTransactions()
    {
        return $this->morphMany(TreasuryTransaction::class, 'related');
    }

}

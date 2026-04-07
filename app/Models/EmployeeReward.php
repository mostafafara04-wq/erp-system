<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeReward extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'amount',
        'reason',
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

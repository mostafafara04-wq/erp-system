<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'work_hours',
        'work_days_per_month',
        'overtime_rate',
        'late_penalty_rate',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}

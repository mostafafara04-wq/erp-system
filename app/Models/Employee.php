<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'salary',
        'work_schedule_id',
    ];

    public function workSchedule()
    {
        return $this->belongsTo(WorkSchedule::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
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

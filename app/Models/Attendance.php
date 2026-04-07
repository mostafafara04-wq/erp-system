<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'worked_hours',
        'overtime_hours',
        'late_minutes',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

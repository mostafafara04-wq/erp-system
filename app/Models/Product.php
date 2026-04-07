<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'code',
        'price',
        'quantity',
        'department_id',
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function warehouse()
    {
        return $this->department ? $this->department->warehouse : null;
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

}

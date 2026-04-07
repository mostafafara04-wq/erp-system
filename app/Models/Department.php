<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Department extends Model
{
    protected $fillable = ['name', 'warehouse_id'];
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }


}

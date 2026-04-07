<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'phone',
        'open_time',
        'close_time',
        'active',
    ];


    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class, 'branch_id', 'id');
    }
    public function departments()
    {
        return $this->hasMany(Department::class, 'branch_id', 'id');
    }
    public function products()
    {
        return $this->hasMany(Product::class, 'branch_id');
    }
}

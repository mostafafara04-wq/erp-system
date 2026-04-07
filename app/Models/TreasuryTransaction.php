<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreasuryTransaction extends Model
{
    protected $fillable = [
        'date',
        'type',
        'amount',
        'related_id',
        'related_type',
        'created_by',
    ];

    public function related()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function balance()
    {
        $deposit = self::where('type', 'deposit')->sum('amount');
        $withdraw = self::where('type', 'withdraw')->sum('amount');
        return $deposit - $withdraw;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesInvoice extends Model
{
    protected $table = 'sales_invoices';

    protected $fillable = ['customer_id', 'user_id', 'branch_id', 'invoice_date', 'total', 'order_id'];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
    public function items()
    {
        return $this->hasMany(SalesInvoiceItem::class);
    }
      public function treasuryTransactions()
    {
        return $this->morphMany(TreasuryTransaction::class, 'related');
    }

}

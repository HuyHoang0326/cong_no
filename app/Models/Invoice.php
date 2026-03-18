<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $table = 'invoices';

    public function item()
    {
        return $this->hasMany(InvoiceItem::class, 'invoices_id');
    }

    public function debt()
    {
        return $this->hasOne(Debt::class, 'invoices_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}

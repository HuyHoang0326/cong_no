<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'cars';

    public function invoiceItem()
    {
        return $this->morphMany(InvoiceItem::class, 'product');
    }

    public function carBrand(){
        return $this->belongsTo(CarBrand::class,'brand_id');
    }
}

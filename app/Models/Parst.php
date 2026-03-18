<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parst extends Model
{
    use HasFactory;
    protected $table = 'parsts';

    public $incrementing = false;
    protected $keyType = 'string';
    public function parstsCategory()
    {
        return $this->belongsTo(ParstsCategory::class, 'parst_category_id');
    }

    public function invoiceItems()
    {
        return $this->morphMany(InvoiceItem::class, 'product');
    }
}

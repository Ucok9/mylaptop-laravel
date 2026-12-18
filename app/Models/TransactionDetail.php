<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'qty',
        'harga_satuan',
        'subtotal',
    ];

    // Hubungkan ke model product
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
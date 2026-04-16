<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $table = 'transaction_details';
    protected $guarded = ['id'];

    public function produk()
    {
        return $this->belongsTo(Product::class, 'product_id'); 
    }
}
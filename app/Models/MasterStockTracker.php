<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterStockTracker extends Model
{
    //
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function productPrice()
    {
        return $this->belongsTo(ProductPrice::class, 'product_price_id');
    }
}

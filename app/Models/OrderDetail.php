<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    //
    protected $guarded = [];

    public function order(){
        return $this->belongsTo(Order::class);
    }
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function product(){
        return $this->belongsTo(Product::class);
    }
     public function productPrice(){
        return $this->belongsTo(ProductPrice::class);
    }
    // public function brand(){
    //     return $this->belongsTo(Brand::class);
    // }
    // public function brandSize(){
    //     return $this->belongsTo(BrandSize::class);
    // }
    // public function color(){
    //     return $this->belongsTo(Color::class);
    // }
    // public function gender(){
    //     return $this->belongsTo(Gender::class);
    // }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderPaymentRecord extends Model
{
    //
    protected $guarded = [];
    
    public function order(){
        return $this->belongsTo(Order::class);
    }
    public function user(){
        return $this->belongsTo(User::class,'created_by_user_id');
    }
}

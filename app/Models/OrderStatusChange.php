<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusChange extends Model
{
    //
    protected $guarded = [];
    
    public function order(){
        return $this->belongsTo(Order::class);
    }
    public function user(){
        return $this->belongsTo(User::class,'updated_by');
    }
    public function statusMaster(){
        return $this->belongsTo(StatusMaster::class,'changed_to_id');
    }
}

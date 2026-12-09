<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    //

    protected $guarded = [];
    protected $casts = [
        'order_date' => 'datetime',
    ];

    protected static function booted(): void
   {
      static::creating(function (Order $order) {
         $order->randomid = Str::random(20);
        //  $product->order_placed_by_id = Auth::id();
      });

      static::addGlobalScope('is_deleted', function (Builder $builder) {
         $builder->where('is_deleted', '0');
      });
   }

   public function customer(){
        return $this->belongsTo(User::class,'customer_id');
   }
   
   public function invendotryUser(){
        return $this->belongsTo(User::class,'order_placed_by_id');
   }
   public function coupon(){
        return $this->belongsTo(Coupon::class);
   }

   public function orderDetails(){
        return $this->hasMany(OrderDetail::class);
   }
   public function statusMaster(){
        return $this->belongsTo(StatusMaster::class);
   }

     public function orderStatusChanges(){
        return $this->hasMany(OrderStatusChange::class)->orderByDesc('id');
    }
    public function customerAddress(){
        return $this->belongsTo(CustomerAddress::class);
    }
    public function customerOrderAddress(){
          return $this->belongsTo(CustomerOrderAddress::class);
    }
   

}

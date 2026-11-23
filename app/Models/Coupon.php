<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Coupon extends Model
{
    //
    protected $guarded = [];
    protected $casts = [
        'starts_from' => 'datetime',
        'ends_at' => 'datetime',
    ];

    protected static function booted(): void
   {
      static::creating(function (Coupon $coupon) {
         $coupon->randomid = Str::random(20);
         $coupon->created_by = Auth::id();
      });

      static::saving(function (Coupon $coupon) {
         if ($coupon->isDirty(['name', 'coupon_code'])) {
               $coupon->slug = $coupon->name.'-'.$coupon->coupon_code;
         }
       });

      static::addGlobalScope('is_deleted', function (Builder $builder) {
         $builder->where('is_deleted', '0');
      });
   }

   public function user(){
        return $this->belongsTo(User::class, 'created_by');
   }


}

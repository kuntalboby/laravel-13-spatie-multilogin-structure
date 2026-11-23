<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CustomerDetail extends Model
{
    //
    protected $guarded = [];
    protected static function booted(): void
   {
    //   static::creating(function (CustomerDetail $custD) {
    //      $custD->slug = Str::random(20);
    //   });
   }

    public function cutomerType(){
        return $this->belongsTo(CustomerType::class);
    }
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    
}

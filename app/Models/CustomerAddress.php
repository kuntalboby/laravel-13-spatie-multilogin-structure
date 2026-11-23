<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CustomerAddress extends Model
{
    //
    protected $guarded = [];
    protected static function booted(): void
    {
        static::creating(function (CustomerAddress $custAdd) {
            $custAdd->slug = Str::random(20);
        });
    }
    public function order(){
        return $this->belongsTo(Order::class);
    }
}

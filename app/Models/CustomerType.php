<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerType extends Model
{
    //
    protected $guarded = [];
    public function customerAddresses(){
        return $this->hasMany(CustomerAddress::class);
    }
}

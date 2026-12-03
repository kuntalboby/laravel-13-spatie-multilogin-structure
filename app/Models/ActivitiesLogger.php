<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ActivitiesLogger extends Model
{
    //
    protected $guarded = [];
    protected static function booted(): void
    {
        static::addGlobalScope('is_deleted', function (Builder $builder) {
            $builder->where('is_deleted', false);
        });

    }
}

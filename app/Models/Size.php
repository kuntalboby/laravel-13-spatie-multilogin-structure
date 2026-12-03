<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Size extends Model
{
    //
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(function (Size $size) {
            $size->randomid = Str::random(20);
        });
        static::saving(function (Size $size) {
            if ($size->isDirty('name') || $size->isDirty('size_for') || $size->isDirty('target_age')) {
                $slugParts = [$size->name, $size->size_for, $size->target_age];
                $size->slug = Str::slug(implode('-', array_filter($slugParts)), '-');
            }
        });

        static::addGlobalScope('is_deleted', function (Builder $builder) {
         $builder->where('is_deleted', '0');
        });
    }

}

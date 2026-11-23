<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Create a new policy instance.
     */
   public function view(User $user): bool{
        return $user->hasPermissionTo('products.view');
        // return $user->hasPermissionTo('products.view') && $user->id === $product->user_id;
   }
    public function create(User $user): bool{
            return $user->hasPermissionTo('products.create');
    }
    public function update(User $user): bool{
            return $user->hasPermissionTo('products.update');
    }
    public function delete(User $user): bool{
            return $user->hasPermissionTo('products.delete');
    }
}

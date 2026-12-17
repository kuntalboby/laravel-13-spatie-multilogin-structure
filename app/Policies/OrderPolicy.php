<?php

namespace App\Policies;

use App\Models\User;

class OrderPolicy
{
    /**
     * Create a new policy instance.
     */
    public function add(User $user): bool{ //place order
        return $user->hasPermissionTo('order.add');
    }
    public function view(User $user): bool{
        return $user->checkPermissionTo('order.view');
    }
    public function delete(User $user): bool{ //place order
        return $user->checkPermissionTo('order.delete');
    }
    public function shipped(User $user): bool{
        return $user->checkPermissionTo('order.shipped');
    }
    public function partiallyReturned(User $user): bool{
        return $user->checkPermissionTo('order.partially_returned');
    }
    public function cancelled(User $user): bool{
        return $user->checkPermissionTo('order.cancelled');
    }
    public function delivered(User $user): bool{
        return $user->checkPermissionTo('order.deliverd');
    }
    
}

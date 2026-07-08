<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->destination_location_id === $user->location_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function approve(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function reject(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function fulfill(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $order->created_by === $user->id;
    }
}

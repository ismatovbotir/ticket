<?php

namespace App\Policies;

use App\Models\Pos;
use App\Models\User;

class PosPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Pos $pos): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Pos $pos): bool
    {
        return $user->isAdmin();
    }
}

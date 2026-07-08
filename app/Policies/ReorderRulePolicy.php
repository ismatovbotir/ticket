<?php

namespace App\Policies;

use App\Models\ReorderRule;
use App\Models\User;

class ReorderRulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, ReorderRule $reorderRule): bool
    {
        return $user->isAdmin();
    }

    /**
     * Reorder rules are synced in from 1C (see ProcessProductSyncBatch) — there is
     * no manual create/update/delete path anymore; the admin screen is read-only.
     */
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, ReorderRule $reorderRule): bool
    {
        return false;
    }

    public function delete(User $user, ReorderRule $reorderRule): bool
    {
        return false;
    }
}

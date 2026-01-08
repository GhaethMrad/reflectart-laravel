<?php

namespace App\Policies;

use App\Models\Brief;
use App\Models\User;

class BriefPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Brief $brief): bool
    {
        return true;
    }

    public function export(?User $user, Brief $brief): bool
    {
        return true;
    }

    public function delete(User $user, Brief $brief): bool
    {
        return $user !== null;
    }

    public function bulkDelete(User $user): bool
    {
        return $user !== null;
    }
}

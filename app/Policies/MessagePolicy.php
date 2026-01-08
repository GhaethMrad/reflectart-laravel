<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\User;

class MessagePolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Message $message): bool
    {
        return true;
    }

    public function export(?User $user): bool
    {
        return true;
    }

    public function delete(User $user, Message $message): bool
    {
        return $user !== null;
    }

    public function bulkDelete(User $user): bool
    {
        return $user !== null;
    }
}

<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class AdminOnlyPolicy
{
    public function before(User $user): ?bool
    {
        return $user->hasRole(UserRole::Admin);
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user): bool
    {
        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user): bool
    {
        return false;
    }

    public function delete(User $user): bool
    {
        return false;
    }
}

<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class CatalogPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole(UserRole::Admin)) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Gestionnaire, UserRole::Preparateur);
    }

    public function view(User $user): bool
    {
        return $user->hasRole(UserRole::Gestionnaire, UserRole::Preparateur);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Gestionnaire);
    }

    public function update(User $user): bool
    {
        return $user->hasRole(UserRole::Gestionnaire);
    }

    public function delete(User $user): bool
    {
        return $user->hasRole(UserRole::Gestionnaire);
    }
}

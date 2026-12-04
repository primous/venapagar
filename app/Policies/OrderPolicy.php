<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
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

    public function view(User $user, Order $order): bool
    {
        if ($user->hasRole(UserRole::Gestionnaire, UserRole::Preparateur)) {
            return true;
        }

        return $order->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Gestionnaire);
    }

    public function update(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Gestionnaire, UserRole::Preparateur);
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->hasRole(UserRole::Gestionnaire);
    }
}

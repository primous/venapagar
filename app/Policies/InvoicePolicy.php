<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole(UserRole::Admin)) {
            return true;
        }

        return null;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->hasRole(UserRole::Gestionnaire, UserRole::Preparateur)) {
            return true;
        }

        return $invoice->order?->user_id === $user->id;
    }
}

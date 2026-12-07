<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->isAdmin() || $user->isRegistration() || $user->isCashier()) {
            return true;
        }

        if ($user->isPatient()) {
            return $invoice->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin() || $user->isRegistration() || $user->isCashier();
    }
}

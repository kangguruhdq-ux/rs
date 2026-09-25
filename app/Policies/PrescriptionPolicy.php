<?php

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function view(User $user, Prescription $prescription): bool
    {
        if ($user->isAdmin() || $user->isPharmacy() || $user->isDoctor() || $user->isNurse()) {
            return true;
        }

        if ($user->isPatient()) {
            return $prescription->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function dispense(User $user, Prescription $prescription): bool
    {
        return $user->isAdmin() || $user->isPharmacy();
    }
}

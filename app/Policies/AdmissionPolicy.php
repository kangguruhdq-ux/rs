<?php

namespace App\Policies;

use App\Models\Admission;
use App\Models\User;

class AdmissionPolicy
{
    public function view(User $user, Admission $admission): bool
    {
        if ($user->isAdmin() || $user->isNurse() || $user->isRegistration() || $user->isDoctor()) {
            return true;
        }

        if ($user->isPatient()) {
            return $admission->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function manage(User $user): bool
    {
        return $user->isAdmin() || $user->isNurse() || $user->isDoctor();
    }
}

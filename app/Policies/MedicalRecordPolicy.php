<?php

namespace App\Policies;

use App\Models\MedicalRecord;
use App\Models\User;

class MedicalRecordPolicy
{
    public function view(User $user, MedicalRecord $record): bool
    {
        if ($user->isAdmin() || $user->isNurse()) {
            return true;
        }

        if ($user->isDoctor()) {
            return true; // Doctors can review clinical history
        }

        if ($user->isPatient()) {
            return $record->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isDoctor();
    }

    public function update(User $user, MedicalRecord $record): bool
    {
        // Only treating doctor or admin can amend
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isDoctor() && $record->doctor_id === $user->doctor?->id;
    }

    public function delete(User $user, MedicalRecord $record): bool
    {
        // Medical records are legally protected; only Super Admin can archive under exceptional policy
        return $user->isSuperAdmin();
    }
}

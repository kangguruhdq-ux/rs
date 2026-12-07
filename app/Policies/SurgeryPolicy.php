<?php

namespace App\Policies;

use App\Models\Surgery;
use App\Models\User;

class SurgeryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isDoctor() || $user->isNurse() || $user->isPatient();
    }

    public function view(User $user, Surgery $surgery): bool
    {
        if ($user->isAdmin() || $user->isDoctor() || $user->isNurse() || $user->isRegistration()) {
            return true;
        }

        if ($user->isPatient()) {
            return $surgery->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isDoctor() || $user->isAdmin();
    }

    public function schedule(User $user, Surgery $surgery): bool
    {
        return $user->isAdmin() || $user->isDoctor();
    }

    public function preop(User $user, Surgery $surgery): bool
    {
        return $user->isDoctor() || $user->isNurse() || $user->isAdmin();
    }

    public function operate(User $user, Surgery $surgery): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDoctor()) {
            return $surgery->doctor_id === $user->doctor?->id;
        }

        return false;
    }

    public function recovery(User $user, Surgery $surgery): bool
    {
        return $user->isNurse() || $user->isDoctor() || $user->isAdmin();
    }

    public function cancel(User $user, Surgery $surgery): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDoctor()) {
            return $surgery->doctor_id === $user->doctor?->id;
        }

        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\LabOrder;
use App\Models\User;

class LabOrderPolicy
{
    public function view(User $user, LabOrder $order): bool
    {
        if ($user->isAdmin() || $user->isLaboratory() || $user->isDoctor() || $user->isNurse()) {
            return true;
        }

        if ($user->isPatient()) {
            return $order->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function process(User $user, LabOrder $order): bool
    {
        return $user->isAdmin() || $user->isLaboratory();
    }
}

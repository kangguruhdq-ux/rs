<?php

namespace App\Policies;

use App\Models\RadiologyOrder;
use App\Models\User;

class RadiologyOrderPolicy
{
    public function view(User $user, RadiologyOrder $order): bool
    {
        if ($user->isAdmin() || $user->isRadiology() || $user->isDoctor() || $user->isNurse()) {
            return true;
        }

        if ($user->isPatient()) {
            return $order->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function process(User $user, RadiologyOrder $order): bool
    {
        return $user->isAdmin() || $user->isRadiology();
    }

    public function verify(User $user, RadiologyOrder $order): bool
    {
        return $user->isAdmin() || $user->isRadiology() || $user->isDoctor();
    }
}

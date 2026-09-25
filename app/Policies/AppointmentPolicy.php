<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function view(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin() || $user->isRegistration() || $user->isNurse()) {
            return true;
        }

        if ($user->isDoctor()) {
            return $appointment->doctor_id === $user->doctor?->id;
        }

        if ($user->isPatient()) {
            return $appointment->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function cancel(User $user, Appointment $appointment): bool
    {
        if (! in_array($appointment->status, [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED], true)) {
            return false;
        }

        if ($user->isAdmin() || $user->isRegistration()) {
            return true;
        }

        if ($user->isPatient()) {
            return $appointment->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function checkIn(User $user, Appointment $appointment): bool
    {
        if ($user->isAdmin() || $user->isRegistration()) {
            return true;
        }

        if ($user->isPatient()) {
            return $appointment->patient_id === $user->patient?->id;
        }

        return false;
    }

    public function consult(User $user, Appointment $appointment): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isDoctor() && $appointment->doctor_id === $user->doctor?->id;
    }
}

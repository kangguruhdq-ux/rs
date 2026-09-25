<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, Document $document): bool
    {
        if ($user->isAdmin() || $user->isRegistration() || $user->isNurse() || $user->isDoctor()) {
            return true;
        }

        if ($user->isPatient()) {
            return $document->patient_id === $user->patient?->id;
        }

        return false;
    }
}

<?php

namespace App\Policies;

use App\Models\ClinicalHistory;
use App\Models\Patient;
use App\Models\User;

class ClinicalHistoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->professional !== null;
    }

    public function create(User $user, Patient $patient): bool
    {
        return $user->can('view', $patient);
    }

    public function update(User $user, ClinicalHistory $history): bool
    {
        return $user->can('view', $history->patient);
    }

    public function delete(User $user, ClinicalHistory $history): bool
    {
        return $this->update($user, $history);
    }
}

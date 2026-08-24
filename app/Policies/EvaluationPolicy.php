<?php

namespace App\Policies;

use App\Models\Evaluation;
use App\Models\Patient;
use App\Models\User;

class EvaluationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->professional !== null;
    }

    public function create(User $user, Patient $patient): bool
    {
        return $user->can('view', $patient);
    }

    public function view(User $user, Evaluation $evaluation): bool
    {
        return $user->can('view', $evaluation->patient);
    }

    public function update(User $user, Evaluation $evaluation): bool
    {
        return $this->view($user, $evaluation);
    }

    public function delete(User $user, Evaluation $evaluation): bool
    {
        return $this->view($user, $evaluation);
    }
}

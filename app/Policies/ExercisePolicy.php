<?php

namespace App\Policies;

use App\Models\Exercise;
use App\Models\User;

class ExercisePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('professional') && $user->professional !== null;
    }

    public function view(User $user, Exercise $exercise): bool
    {
        return $this->viewAny($user)
            && ($exercise->professional_id === null || $exercise->professional_id === $user->professional->id);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Exercise $exercise): bool
    {
        return $exercise->professional_id !== null && $this->view($user, $exercise);
    }

    public function delete(User $user, Exercise $exercise): bool
    {
        return $this->update($user, $exercise);
    }
}

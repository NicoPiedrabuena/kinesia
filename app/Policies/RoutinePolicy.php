<?php

namespace App\Policies;

use App\Models\Routine;
use App\Models\User;

class RoutinePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('professional') && $user->professional !== null;
    }

    public function view(User $user, Routine $routine): bool
    {
        return $user->professional?->is($routine->professional) === true;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Routine $routine): bool
    {
        return $this->view($user, $routine);
    }

    public function delete(User $user, Routine $routine): bool
    {
        return $this->view($user, $routine);
    }
}

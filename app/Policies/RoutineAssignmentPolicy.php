<?php

namespace App\Policies;

use App\Models\RoutineAssignment;
use App\Models\User;

class RoutineAssignmentPolicy
{
    public function view(User $user, RoutineAssignment $assignment): bool
    {
        return $user->hasRole('patient') && $user->patient?->is($assignment->patient) === true;
    }

    public function execute(User $user, RoutineAssignment $assignment): bool
    {
        return $this->view($user, $assignment) && $assignment->status === 'active';
    }
}

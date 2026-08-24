<?php

namespace App\Http\Controllers;

use App\Models\PatientExerciseLog;
use App\Models\PatientFeedback;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfessionalDashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $professional = $request->user()->professional;
        if (! $professional) {
            return Inertia::render('Professional/Dashboard', ['metrics' => [
                'patients' => 0,
                'active_assignments' => 0,
                'completed_this_week' => 0,
                'feedback_this_week' => 0,
            ]]);
        }

        $assignmentIds = $professional->patients()->with('routineAssignments:id,patient_id')->get()
            ->flatMap->routineAssignments->pluck('id');

        return Inertia::render('Professional/Dashboard', [
            'metrics' => [
                'patients' => $professional->patients()->count(),
                'active_assignments' => $professional->routines()->withCount(['assignments as active_assignments_count' => fn ($query) => $query->where('status', 'active')])->get()->sum('active_assignments_count'),
                'completed_this_week' => PatientExerciseLog::query()->whereIn('routine_assignment_id', $assignmentIds)->where('status', 'completed')->where('completed_at', '>=', now()->startOfWeek())->count(),
                'feedback_this_week' => PatientFeedback::query()->whereIn('routine_assignment_id', $assignmentIds)->where('performed_at', '>=', now()->startOfWeek())->count(),
            ],
        ]);
    }
}

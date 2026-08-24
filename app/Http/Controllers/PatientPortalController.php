<?php

namespace App\Http\Controllers;

use App\Models\RoutineAssignment;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PatientPortalController extends Controller
{
    public function dashboard(Request $request): Response
    {
        $patient = $request->user()->patient;
        $assignment = $patient?->routineAssignments()->where('status', 'active')->whereDate('start_date', '<=', today())->where(fn ($q) => $q->whereNull('end_date')->orWhereDate('end_date', '>=', today()))->withCount('logs')->with('routine:id,name,objective')->latest()->first();

        return Inertia::render('Patient/Dashboard', ['patient' => $patient, 'assignment' => $assignment]);
    }

    public function index(Request $request): Response
    {
        $assignments = $request->user()->patient?->routineAssignments()->with(['routine' => fn ($q) => $q->withCount('days')])->latest()->get() ?? collect();

        return Inertia::render('Patient/Routines/Index', ['assignments' => $assignments]);
    }

    public function show(RoutineAssignment $assignment): Response
    {
        $this->authorize('view', $assignment);
        $assignment->load(['routine.days.exercises.exercise.media', 'logs' => fn ($q) => $q->whereDate('scheduled_date', today()), 'feedback' => fn ($q) => $q->latest()->limit(5)]);

        return Inertia::render('Patient/Routines/Show', ['assignment' => $assignment, 'today' => today()->toDateString()]);
    }
}

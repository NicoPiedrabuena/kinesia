<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PatientProgressController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $patient = $request->user()->patient;
        $assignments = $patient?->routineAssignments()->with('routine:id,name')->withCount([
            'logs',
            'logs as completed_logs_count' => fn ($query) => $query->where('status', 'completed'),
            'logs as skipped_logs_count' => fn ($query) => $query->where('status', 'skipped'),
        ])->with(['feedback' => fn ($query) => $query->latest('performed_at')->limit(10)])->latest()->get() ?? collect();

        $total = $assignments->sum('logs_count');
        $completed = $assignments->sum('completed_logs_count');

        return Inertia::render('Patient/Progress', [
            'assignments' => $assignments,
            'summary' => [
                'completed' => $completed,
                'skipped' => $assignments->sum('skipped_logs_count'),
                'adherence' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
            ],
        ]);
    }
}

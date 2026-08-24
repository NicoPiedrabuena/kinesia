<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TrackingController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $professional = $request->user()->professional;
        if (! $professional) {
            return Inertia::render('Professional/Tracking/Index', ['patients' => []]);
        }

        $patients = $professional->patients()
            ->whereHas('routineAssignments', fn ($query) => $query->where('status', 'active'))
            ->with(['routineAssignments' => fn ($query) => $query->where('status', 'active')
                ->with('routine:id,name')
                ->withCount([
                    'logs',
                    'logs as completed_logs_count' => fn ($logs) => $logs->where('status', 'completed'),
                ])
                ->with(['feedback' => fn ($feedback) => $feedback->latest('performed_at')->limit(1)]),
            ])
            ->orderBy('last_name')->orderBy('first_name')->get();

        return Inertia::render('Professional/Tracking/Index', ['patients' => $patients]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PatientCalendarController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $patient = $request->user()->patient;
        $from = today()->startOfMonth();
        $to = today()->addMonths(2)->endOfMonth();
        $appointments = $patient?->appointments()->whereBetween('starts_at', [$from, $to])
            ->whereNot('status', 'cancelled')->orderBy('starts_at')->get() ?? collect();

        return Inertia::render('Patient/Calendar', ['appointments' => $appointments]);
    }
}

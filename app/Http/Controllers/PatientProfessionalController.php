<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PatientProfessionalController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $professional = $request->user()->patient?->professional;

        return Inertia::render('Patient/Professional', ['professional' => $professional ? [
            'full_name' => trim($professional->first_name.' '.$professional->last_name),
            'phone' => $professional->phone,
            'email' => $professional->user->email,
            'license_number' => $professional->license_number,
            'specialty' => $professional->specialty,
            'social_links' => $professional->social_links,
            'contact_details' => $professional->contact_details,
        ] : null]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClinicalHistoryRequest;
use App\Models\ClinicalHistory;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClinicalHistoryController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', ClinicalHistory::class);
        $histories = ClinicalHistory::forProfessional($request->user()->professional)->with('patient:id,first_name,last_name')->latest('entry_date')->paginate(15);

        return Inertia::render('Professional/Evolutions/Index', compact('histories'));
    }

    public function create(Patient $patient): Response
    {
        $this->authorize('create', [ClinicalHistory::class, $patient]);

        return Inertia::render('Professional/Evolutions/Create', compact('patient'));
    }

    public function store(ClinicalHistoryRequest $request, Patient $patient): RedirectResponse
    {
        $patient->clinicalHistories()->create($request->validated());

        return redirect()->route('professional.patients.show', $patient)->with('success', 'Evolución registrada.');
    }

    public function edit(Patient $patient, ClinicalHistory $history): Response
    {
        $this->authorize('update', $history);

        return Inertia::render('Professional/Evolutions/Edit', compact('patient', 'history'));
    }

    public function update(ClinicalHistoryRequest $request, Patient $patient, ClinicalHistory $history): RedirectResponse
    {
        $history->update($request->validated());

        return redirect()->route('professional.patients.show', $patient)->with('success', 'Evolución actualizada.');
    }

    public function destroy(Patient $patient, ClinicalHistory $history): RedirectResponse
    {
        $this->authorize('delete', $history);
        $history->delete();

        return redirect()->route('professional.patients.show', $patient)->with('success', 'Evolución eliminada.');
    }
}

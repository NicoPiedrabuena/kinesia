<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PatientController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Patient::class);
        $search = trim((string) $request->query('search'));

        $patients = Patient::query()
            ->forProfessional($request->user()->professional)
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            }))
            ->orderBy('last_name')->orderBy('first_name')
            ->paginate(15)->withQueryString();

        return Inertia::render('Professional/Patients/Index', [
            'patients' => $patients,
            'filters' => ['search' => $search],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Patient::class);

        return Inertia::render('Professional/Patients/Create');
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        $patient = $request->user()->professional->patients()->create($request->validated());

        return redirect()->route('professional.patients.show', $patient)->with('success', 'Paciente creado correctamente.');
    }

    public function show(Patient $patient): Response
    {
        $this->authorize('view', $patient);
        $patient->load([
            'evaluations' => fn ($query) => $query->latest('evaluation_date')->withCount('measurements'),
            'clinicalHistories' => fn ($query) => $query->latest('entry_date'),
        ]);

        return Inertia::render('Professional/Patients/Show', ['patient' => $patient]);
    }

    public function edit(Patient $patient): Response
    {
        $this->authorize('update', $patient);

        return Inertia::render('Professional/Patients/Edit', ['patient' => $patient]);
    }

    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        $patient->update($request->validated());

        return redirect()->route('professional.patients.show', $patient)->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $this->authorize('delete', $patient);
        $patient->delete();

        return redirect()->route('professional.patients.index')->with('success', 'Paciente archivado correctamente.');
    }
}

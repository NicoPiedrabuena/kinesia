<?php

namespace App\Http\Controllers;

use App\Http\Requests\EvaluationRequest;
use App\Models\Evaluation;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class EvaluationController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Evaluation::class);
        $evaluations = Evaluation::forProfessional($request->user()->professional)->with('patient:id,first_name,last_name')
            ->latest('evaluation_date')->paginate(15);

        return Inertia::render('Professional/Evaluations/Index', compact('evaluations'));
    }

    public function create(Patient $patient): Response
    {
        $this->authorize('create', [Evaluation::class, $patient]);

        return Inertia::render('Professional/Evaluations/Create', compact('patient'));
    }

    public function store(EvaluationRequest $request, Patient $patient): RedirectResponse
    {
        $evaluation = DB::transaction(function () use ($request, $patient) {
            $data = $request->validated();
            $measurements = $data['measurements'] ?? [];
            unset($data['measurements']);
            $evaluation = $patient->evaluations()->create($data);
            $evaluation->measurements()->createMany($measurements);

            return $evaluation;
        });

        return redirect()->route('professional.patients.evaluations.show', [$patient, $evaluation])->with('success', 'Evaluación registrada.');
    }

    public function show(Patient $patient, Evaluation $evaluation): Response
    {
        $this->authorize('view', $evaluation);
        $evaluation->load('measurements');

        return Inertia::render('Professional/Evaluations/Show', compact('patient', 'evaluation'));
    }

    public function edit(Patient $patient, Evaluation $evaluation): Response
    {
        $this->authorize('update', $evaluation);
        $evaluation->load('measurements');

        return Inertia::render('Professional/Evaluations/Edit', compact('patient', 'evaluation'));
    }

    public function update(EvaluationRequest $request, Patient $patient, Evaluation $evaluation): RedirectResponse
    {
        DB::transaction(function () use ($request, $evaluation) {
            $data = $request->validated();
            $measurements = $data['measurements'] ?? [];
            unset($data['measurements']);
            $evaluation->update($data);
            $evaluation->measurements()->delete();
            $evaluation->measurements()->createMany($measurements);
        });

        return redirect()->route('professional.patients.evaluations.show', [$patient, $evaluation])->with('success', 'Evaluación actualizada.');
    }

    public function destroy(Patient $patient, Evaluation $evaluation): RedirectResponse
    {
        $this->authorize('delete', $evaluation);
        $evaluation->delete();

        return redirect()->route('professional.patients.show', $patient)->with('success', 'Evaluación archivada.');
    }
}

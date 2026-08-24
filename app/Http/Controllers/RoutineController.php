<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoutineAssignmentRequest;
use App\Http\Requests\RoutineRequest;
use App\Models\Exercise;
use App\Models\Routine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class RoutineController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Routine::class);
        $search = trim((string) $request->query('search'));
        $routines = Routine::query()->forProfessional($request->user()->professional)
            ->withCount(['days', 'assignments'])->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()->paginate(12)->withQueryString();

        return Inertia::render('Professional/Routines/Index', ['routines' => $routines, 'filters' => ['search' => $search]]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', Routine::class);

        return Inertia::render('Professional/Routines/Create', ['exercises' => $this->exerciseOptions($request)]);
    }

    public function store(RoutineRequest $request): RedirectResponse
    {
        $routine = DB::transaction(function () use ($request) {
            $routine = $request->user()->professional->routines()->create(Arr::except($request->validated(), 'days'));
            $this->syncDays($routine, $request->validated('days'));

            return $routine;
        });

        return redirect()->route('professional.routines.show', $routine)->with('success', 'Rutina creada correctamente.');
    }

    public function show(Request $request, Routine $routine): Response
    {
        $this->authorize('view', $routine);
        $routine->load(['days.exercises.exercise', 'assignments.patient'])->loadCount('assignments');

        return Inertia::render('Professional/Routines/Show', [
            'routine' => $routine,
            'patients' => $request->user()->professional->patients()->orderBy('last_name')->get(['id', 'first_name', 'last_name']),
        ]);
    }

    public function edit(Request $request, Routine $routine): Response
    {
        $this->authorize('update', $routine);

        return Inertia::render('Professional/Routines/Edit', ['routine' => $routine->load('days.exercises'), 'exercises' => $this->exerciseOptions($request)]);
    }

    public function update(RoutineRequest $request, Routine $routine): RedirectResponse
    {
        DB::transaction(function () use ($request, $routine) {
            $routine->update(Arr::except($request->validated(), 'days'));
            $routine->days()->delete();
            $this->syncDays($routine, $request->validated('days'));
        });

        return redirect()->route('professional.routines.show', $routine)->with('success', 'Rutina actualizada correctamente.');
    }

    public function destroy(Routine $routine): RedirectResponse
    {
        $this->authorize('delete', $routine);
        $routine->delete();

        return redirect()->route('professional.routines.index')->with('success', 'Rutina archivada correctamente.');
    }

    public function duplicate(Routine $routine): RedirectResponse
    {
        $this->authorize('view', $routine);
        $copy = DB::transaction(function () use ($routine) {
            $routine->load('days.exercises');
            $copy = $routine->replicate()->fill(['name' => $routine->name.' (copia)', 'status' => 'draft']);
            $copy->save();
            foreach ($routine->days as $day) {
                $newDay = $copy->days()->create($day->only('name', 'position'));
                foreach ($day->exercises as $exercise) {
                    $newDay->exercises()->create($exercise->only(['exercise_id', 'position', 'sets', 'repetitions', 'weight', 'duration_seconds', 'rest_seconds', 'instructions']));
                }
            }

            return $copy;
        });

        return redirect()->route('professional.routines.edit', $copy)->with('success', 'Rutina duplicada.');
    }

    public function assign(RoutineAssignmentRequest $request, Routine $routine): RedirectResponse
    {
        $routine->assignments()->create($request->validated());

        return back()->with('success', 'Rutina asignada al paciente.');
    }

    private function syncDays(Routine $routine, array $days): void
    {
        foreach ($days as $dayIndex => $dayData) {
            $day = $routine->days()->create(['name' => $dayData['name'], 'position' => $dayIndex + 1]);
            foreach ($dayData['exercises'] as $index => $exercise) {
                $day->exercises()->create($exercise + ['position' => $index + 1]);
            }
        }
    }

    private function exerciseOptions(Request $request)
    {
        return Exercise::query()->availableTo($request->user()->professional)->where('active', true)->orderBy('name')->get(['id', 'name', 'category', 'body_area']);
    }
}

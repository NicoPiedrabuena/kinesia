<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExerciseRequest;
use App\Models\Exercise;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ExerciseController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Exercise::class);
        $filters = $request->only(['search', 'category', 'body_area', 'origin', 'status']);

        $exercises = Exercise::query()->availableTo($request->user()->professional)
            ->with('media')->when($filters['search'] ?? null, fn ($q, $value) => $q->where('name', 'like', '%'.trim($value).'%'))
            ->when($filters['category'] ?? null, fn ($q, $value) => $q->where('category', $value))
            ->when($filters['body_area'] ?? null, fn ($q, $value) => $q->where('body_area', $value))
            ->when(($filters['origin'] ?? null) === 'system', fn ($q) => $q->whereNull('professional_id'))
            ->when(($filters['origin'] ?? null) === 'mine', fn ($q) => $q->where('professional_id', $request->user()->professional->id))
            ->when(($filters['status'] ?? null) === 'active', fn ($q) => $q->where('active', true))
            ->when(($filters['status'] ?? null) === 'inactive', fn ($q) => $q->where('active', false))
            ->orderBy('name')->paginate(12)->withQueryString();

        return Inertia::render('Professional/Exercises/Index', [
            'exercises' => $exercises,
            'filters' => $filters,
            'options' => [
                'categories' => Exercise::query()->availableTo($request->user()->professional)->distinct()->orderBy('category')->pluck('category'),
                'bodyAreas' => Exercise::query()->availableTo($request->user()->professional)->distinct()->orderBy('body_area')->pluck('body_area'),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Exercise::class);

        return Inertia::render('Professional/Exercises/Create');
    }

    public function store(ExerciseRequest $request): RedirectResponse
    {
        $exercise = $request->user()->professional->exercises()->create(Arr::except($request->validated(), ['image', 'video']));
        $this->storeMedia($request, $exercise);

        return redirect()->route('professional.exercises.show', $exercise)->with('success', 'Ejercicio creado correctamente.');
    }

    public function show(Exercise $exercise): Response
    {
        $this->authorize('view', $exercise);

        return Inertia::render('Professional/Exercises/Show', ['exercise' => $exercise->load('media')]);
    }

    public function edit(Exercise $exercise): Response
    {
        $this->authorize('update', $exercise);

        return Inertia::render('Professional/Exercises/Edit', ['exercise' => $exercise->load('media')]);
    }

    public function update(ExerciseRequest $request, Exercise $exercise): RedirectResponse
    {
        $exercise->update(Arr::except($request->validated(), ['image', 'video']));
        $this->storeMedia($request, $exercise);

        return redirect()->route('professional.exercises.show', $exercise)->with('success', 'Ejercicio actualizado correctamente.');
    }

    public function destroy(Exercise $exercise): RedirectResponse
    {
        $this->authorize('delete', $exercise);
        if ($exercise->routineEntries()->exists()) {
            $exercise->update(['active' => false]);

            return redirect()->route('professional.exercises.index')->with('success', 'El ejercicio está usado en una rutina y fue desactivado para conservar el historial.');
        }

        foreach ($exercise->media as $media) {
            Storage::disk($media->disk)->delete($media->path);
        }
        $exercise->delete();

        return redirect()->route('professional.exercises.index')->with('success', 'Ejercicio eliminado correctamente.');
    }

    private function storeMedia(ExerciseRequest $request, Exercise $exercise): void
    {
        foreach (['image', 'video'] as $type) {
            if (! $file = $request->file($type)) {
                continue;
            }
            $disk = config('filesystems.default');
            $path = $file->store("exercises/{$exercise->id}", $disk);
            $old = $exercise->media()->where('type', $type)->first();
            $exercise->media()->updateOrCreate(['type' => $type], [
                'disk' => $disk, 'path' => $path, 'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(), 'size' => $file->getSize(),
            ]);
            if ($old && ($old->disk !== $disk || $old->path !== $path)) {
                Storage::disk($old->disk)->delete($old->path);
            }
        }
    }
}

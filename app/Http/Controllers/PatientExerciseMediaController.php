<?php

namespace App\Http\Controllers;

use App\Models\ExerciseMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PatientExerciseMediaController extends Controller
{
    public function __invoke(Request $request, ExerciseMedia $media): RedirectResponse
    {
        $allowed = $request->user()->patient?->routineAssignments()->whereHas('routine.days.exercises', fn ($query) => $query->where('exercise_id', $media->exercise_id))->exists();
        abort_unless($allowed, 403);
        abort_unless(Storage::disk($media->disk)->exists($media->path), 404);

        return redirect()->away(Storage::disk($media->disk)->temporaryUrl($media->path, now()->addMinutes(5)));
    }
}

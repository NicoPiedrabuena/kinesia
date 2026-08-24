<?php

namespace App\Http\Controllers;

use App\Models\ExerciseMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ExerciseMediaController extends Controller
{
    public function __invoke(ExerciseMedia $media): RedirectResponse
    {
        $this->authorize('view', $media->exercise);
        abort_unless(Storage::disk($media->disk)->exists($media->path), 404);

        return redirect()->away(Storage::disk($media->disk)->temporaryUrl($media->path, now()->addMinutes(5)));
    }
}

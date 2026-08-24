<?php

namespace App\Http\Controllers;

use App\Models\RoutineAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientExecutionController extends Controller
{
    public function log(Request $request, RoutineAssignment $assignment): RedirectResponse
    {
        $this->authorize('execute', $assignment);
        $data = $request->validate(['routine_exercise_id' => ['required', Rule::exists('routine_exercises', 'id')->whereIn('routine_day_id', $assignment->routine->days()->pluck('id'))], 'status' => ['required', Rule::in(['scheduled', 'completed', 'skipped'])], 'scheduled_date' => ['required', 'date', 'before_or_equal:today']]);
        $assignment->logs()->updateOrCreate(['routine_exercise_id' => $data['routine_exercise_id'], 'scheduled_date' => $data['scheduled_date']], ['status' => $data['status'], 'completed_at' => $data['status'] === 'completed' ? now() : null]);

        return back();
    }

    public function feedback(Request $request, RoutineAssignment $assignment): RedirectResponse
    {
        $this->authorize('execute', $assignment);
        $data = $request->validate(['pain_before' => ['nullable', 'integer', 'between:0,10'], 'pain_after' => ['nullable', 'integer', 'between:0,10'], 'difficulty' => ['nullable', Rule::in(['easy', 'adequate', 'hard'])], 'comment' => ['nullable', 'string', 'max:2000']]);
        $assignment->feedback()->create($data + ['performed_at' => now()]);

        return back()->with('success', 'Sesión registrada. ¡Buen trabajo!');
    }
}

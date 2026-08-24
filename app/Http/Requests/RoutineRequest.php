<?php

namespace App\Http\Requests;

use App\Models\Exercise;
use App\Models\Routine;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoutineRequest extends FormRequest
{
    public function authorize(): bool
    {
        $routine = $this->route('routine');

        return $routine ? $this->user()->can('update', $routine) : $this->user()->can('create', Routine::class);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'], 'description' => ['nullable', 'string', 'max:5000'], 'objective' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'], 'end_date' => ['nullable', 'date', 'after_or_equal:start_date'], 'status' => ['required', Rule::in(['draft', 'active', 'inactive'])], 'is_template' => ['required', 'boolean'],
            'days' => ['required', 'array', 'min:1', 'max:14'], 'days.*.name' => ['required', 'string', 'max:80'], 'days.*.exercises' => ['required', 'array', 'min:1', 'max:30'],
            'days.*.exercises.*.exercise_id' => ['required', 'integer'], 'days.*.exercises.*.sets' => ['nullable', 'integer', 'min:1', 'max:99'], 'days.*.exercises.*.repetitions' => ['nullable', 'integer', 'min:1', 'max:999'],
            'days.*.exercises.*.weight' => ['nullable', 'numeric', 'min:0', 'max:9999'], 'days.*.exercises.*.duration_seconds' => ['nullable', 'integer', 'min:1', 'max:86400'],
            'days.*.exercises.*.rest_seconds' => ['nullable', 'integer', 'min:0', 'max:3600'], 'days.*.exercises.*.instructions' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $ids = collect($this->input('days', []))->pluck('exercises')->flatten(1)->pluck('exercise_id')->filter()->unique();
            $valid = Exercise::query()->availableTo($this->user()->professional)->whereIn('id', $ids)->count();
            if ($valid !== $ids->count()) {
                $validator->errors()->add('days', 'Uno o más ejercicios no están disponibles.');
            }
        });
    }
}

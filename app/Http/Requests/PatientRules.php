<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

final class PatientRules
{
    public static function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'physical_activity' => ['nullable', 'string', 'max:2000'],
            'sedentary_hours' => ['nullable', 'numeric', 'between:0,24'],
            'sleep_hours' => ['nullable', 'numeric', 'between:0,24'],
            'food_quality' => ['nullable', Rule::in(['very_good', 'good', 'regular', 'bad', 'very_bad'])],
            'injury_history' => ['nullable', 'string', 'max:5000'],
            'medications' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use App\Models\Evaluation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $evaluation = $this->route('evaluation');

        return $evaluation ? $this->user()->can('update', $evaluation) : $this->user()->can('create', [Evaluation::class, $this->route('patient')]);
    }

    public function rules(): array
    {
        return [
            'evaluation_date' => ['required', 'date'], 'reason' => ['required', 'string', 'max:255'],
            'diagnosis' => ['nullable', 'string', 'max:5000'], 'objective' => ['nullable', 'string', 'max:5000'],
            'observations' => ['nullable', 'string', 'max:5000'], 'measurements' => ['array', 'max:50'],
            'measurements.*.type' => ['required', 'string', 'max:100'], 'measurements.*.name' => ['required', 'string', 'max:150'],
            'measurements.*.side' => ['nullable', Rule::in(['left', 'right', 'bilateral', 'not_applicable'])],
            'measurements.*.value' => ['nullable', 'string', 'max:100'], 'measurements.*.unit' => ['nullable', 'string', 'max:50'],
            'measurements.*.notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}

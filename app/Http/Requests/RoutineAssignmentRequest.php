<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoutineAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('routine'));
    }

    public function rules(): array
    {
        return ['patient_id' => ['required', Rule::exists('patients', 'id')->where('professional_id', $this->user()->professional->id)->whereNull('deleted_at')], 'start_date' => ['required', 'date'], 'end_date' => ['nullable', 'date', 'after_or_equal:start_date'], 'status' => ['required', Rule::in(['active', 'paused', 'completed'])]];
    }
}

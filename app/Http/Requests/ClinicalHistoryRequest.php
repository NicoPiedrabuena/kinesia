<?php

namespace App\Http\Requests;

use App\Models\ClinicalHistory;
use Illuminate\Foundation\Http\FormRequest;

class ClinicalHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $history = $this->route('history');

        return $history ? $this->user()->can('update', $history) : $this->user()->can('create', [ClinicalHistory::class, $this->route('patient')]);
    }

    public function rules(): array
    {
        return ['entry_date' => ['required', 'date'], 'title' => ['required', 'string', 'max:255'], 'notes' => ['required', 'string', 'max:10000']];
    }
}

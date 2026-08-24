<?php

namespace App\Http\Requests;

use App\Models\Appointment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $appointment = $this->route('appointment');

        return $appointment
            ? $this->user()->can('update', $appointment)
            : $this->user()->can('create', Appointment::class);
    }

    public function rules(): array
    {
        $professional = $this->user()->professional;

        return [
            'patient_id' => ['required', Rule::exists('patients', 'id')->where('professional_id', $professional->id)->whereNull('deleted_at')],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'status' => ['required', Rule::in(['scheduled', 'confirmed', 'completed', 'cancelled', 'absent'])],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->hasAny(['starts_at', 'ends_at'])) {
                return;
            }

            $overlaps = $this->user()->professional->appointments()
                ->whereNot('status', 'cancelled')
                ->when($this->route('appointment'), fn ($query, Appointment $appointment) => $query->whereKeyNot($appointment->id))
                ->where('starts_at', '<', $this->date('ends_at'))
                ->where('ends_at', '>', $this->date('starts_at'))
                ->exists();

            if ($overlaps) {
                $validator->errors()->add('starts_at', 'El horario se superpone con otro turno activo.');
            }
        }];
    }
}

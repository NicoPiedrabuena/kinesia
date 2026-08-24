<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentRequest;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Appointment::class);
        $date = $request->date('date', today());
        $appointments = Appointment::query()->forProfessional($request->user()->professional)
            ->whereDate('starts_at', $date)->with('patient:id,first_name,last_name')->orderBy('starts_at')->get();

        return Inertia::render('Professional/Appointments/Index', [
            'appointments' => $appointments,
            'date' => $date->toDateString(),
        ]);
    }

    public function create(Request $request): Response
    {
        $this->authorize('create', Appointment::class);

        return Inertia::render('Professional/Appointments/Create', [
            'patients' => $this->patients($request),
            'initialDate' => $request->string('date')->toString() ?: today()->toDateString(),
        ]);
    }

    public function store(AppointmentRequest $request): RedirectResponse
    {
        $appointment = $request->user()->professional->appointments()->create($request->validated());

        return redirect()->route('professional.appointments.index', ['date' => $appointment->starts_at->toDateString()])->with('success', 'Turno creado correctamente.');
    }

    public function edit(Request $request, Appointment $appointment): Response
    {
        $this->authorize('update', $appointment);

        return Inertia::render('Professional/Appointments/Edit', ['appointment' => $appointment, 'patients' => $this->patients($request)]);
    }

    public function update(AppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $appointment->update($request->validated());

        return redirect()->route('professional.appointments.index', ['date' => $appointment->starts_at->toDateString()])->with('success', 'Turno actualizado correctamente.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->authorize('delete', $appointment);
        $date = $appointment->starts_at->toDateString();
        $appointment->delete();

        return redirect()->route('professional.appointments.index', ['date' => $date])->with('success', 'Turno eliminado.');
    }

    private function patients(Request $request): array
    {
        return $request->user()->professional->patients()->orderBy('last_name')->orderBy('first_name')->get(['id', 'first_name', 'last_name'])->all();
    }
}

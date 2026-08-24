<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    private function users(): array
    {
        $this->seed(RolePermissionSeeder::class);
        $professional = User::factory()->create();
        $professional->professional()->create([
            'first_name' => 'Laura', 'last_name' => 'Kinesióloga', 'phone' => '1122334455',
            'license_number' => 'MN 123', 'specialty' => 'Traumatología',
            'contact_details' => ['address' => 'Consultorio Central'],
        ]);
        $professional->assignRole('professional');
        $patientUser = User::factory()->create();
        $patientUser->assignRole('patient');
        $patient = Patient::factory()->for($professional->professional)->create(['user_id' => $patientUser->id]);

        return compact('professional', 'patientUser', 'patient');
    }

    public function test_professional_can_manage_owned_appointments(): void
    {
        ['professional' => $professional, 'patient' => $patient] = $this->users();
        $data = ['patient_id' => $patient->id, 'starts_at' => '2026-09-01 10:00:00', 'ends_at' => '2026-09-01 11:00:00', 'status' => 'scheduled', 'location' => 'Consultorio'];

        $this->actingAs($professional)->post(route('professional.appointments.store'), $data)->assertSessionHasNoErrors();
        $appointment = $professional->professional->appointments()->firstOrFail();
        $this->actingAs($professional)->get(route('professional.appointments.index', ['date' => '2026-09-01']))->assertOk()->assertSee($patient->first_name);
        $this->actingAs($professional)->patch(route('professional.appointments.update', $appointment), $data + ['status' => 'confirmed'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('appointments', ['id' => $appointment->id, 'status' => 'confirmed']);
        $this->actingAs($professional)->delete(route('professional.appointments.destroy', $appointment))->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('appointments', ['id' => $appointment->id]);
    }

    public function test_appointment_rejects_overlap_and_foreign_patient(): void
    {
        ['professional' => $professional, 'patient' => $patient] = $this->users();
        $professional->professional->appointments()->create(['patient_id' => $patient->id, 'starts_at' => '2026-09-01 10:00:00', 'ends_at' => '2026-09-01 11:00:00', 'status' => 'scheduled']);

        $this->actingAs($professional)->post(route('professional.appointments.store'), ['patient_id' => $patient->id, 'starts_at' => '2026-09-01 10:30:00', 'ends_at' => '2026-09-01 11:30:00', 'status' => 'scheduled'])->assertSessionHasErrors('starts_at');
        $otherPatient = Patient::factory()->create();
        $this->actingAs($professional)->post(route('professional.appointments.store'), ['patient_id' => $otherPatient->id, 'starts_at' => '2026-09-02 10:00:00', 'ends_at' => '2026-09-02 11:00:00', 'status' => 'scheduled'])->assertSessionHasErrors('patient_id');
    }

    public function test_patient_sees_calendar_and_professional_profile(): void
    {
        ['patientUser' => $patientUser, 'patient' => $patient] = $this->users();
        $patient->professional->appointments()->create(['patient_id' => $patient->id, 'starts_at' => today()->addDay()->setTime(10, 0), 'ends_at' => today()->addDay()->setTime(11, 0), 'status' => 'confirmed', 'location' => 'Consultorio Central']);

        $this->actingAs($patientUser)->get(route('patient.calendar'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Patient/Calendar')->has('appointments', 1)->where('appointments.0.location', 'Consultorio Central'));
        $this->actingAs($patientUser)->get(route('patient.professional'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Patient/Professional')->where('professional.full_name', 'Laura Kinesióloga')->where('professional.license_number', 'MN 123'));
    }

    public function test_other_professional_cannot_edit_appointment(): void
    {
        ['professional' => $professional, 'patient' => $patient] = $this->users();
        $appointment = $professional->professional->appointments()->create(['patient_id' => $patient->id, 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addHour(), 'status' => 'scheduled']);
        $other = User::factory()->create();
        $other->professional()->create(['first_name' => 'Otro', 'last_name' => 'Profesional']);
        $other->assignRole('professional');

        $this->actingAs($other)->get(route('professional.appointments.edit', $appointment))->assertForbidden();
    }
}

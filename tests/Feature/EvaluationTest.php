<?php

namespace Tests\Feature;

use App\Models\Evaluation;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationTest extends TestCase
{
    use RefreshDatabase;

    private function professional(): User
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->professional()->create(['first_name' => 'Profesional', 'last_name' => 'Prueba']);
        $user->assignRole('professional');

        return $user;
    }

    public function test_evaluation_saves_dynamic_measurements_and_can_be_updated(): void
    {
        $user = $this->professional();
        $patient = Patient::factory()->for($user->professional)->create();
        $payload = ['evaluation_date' => '2026-08-21', 'reason' => 'Dolor de hombro', 'diagnosis' => 'Tendinopatía', 'objective' => 'Recuperar movilidad', 'measurements' => [
            ['type' => 'shoulder', 'name' => 'Rotación interna', 'side' => 'right', 'value' => '45', 'unit' => '°', 'notes' => null],
            ['type' => 'strength', 'name' => 'Fuerza', 'side' => 'right', 'value' => '4', 'unit' => '/5', 'notes' => null],
        ]];
        $this->actingAs($user)->post(route('professional.patients.evaluations.store', $patient), $payload)->assertSessionHasNoErrors();
        $evaluation = Evaluation::firstOrFail();
        $this->assertCount(2, $evaluation->measurements);

        $payload['reason'] = 'Control de hombro';
        $payload['measurements'] = [$payload['measurements'][0]];
        $this->actingAs($user)->patch(route('professional.patients.evaluations.update', [$patient, $evaluation]), $payload)->assertSessionHasNoErrors();
        $this->assertSame('Control de hombro', $evaluation->refresh()->reason);
        $this->assertCount(1, $evaluation->measurements);
    }

    public function test_other_professional_cannot_access_evaluation_or_history_by_url(): void
    {
        $owner = $this->professional();
        $intruder = $this->professional();
        $patient = Patient::factory()->for($owner->professional)->create();
        $evaluation = $patient->evaluations()->create(['evaluation_date' => now(), 'reason' => 'Inicial']);
        $history = $patient->clinicalHistories()->create(['entry_date' => now(), 'title' => 'Sesión', 'notes' => 'Evolución']);
        $this->actingAs($intruder)->get(route('professional.patients.evaluations.show', [$patient, $evaluation]))->assertForbidden();
        $this->actingAs($intruder)->get(route('professional.patients.evaluations.edit', [$patient, $evaluation]))->assertForbidden();
        $this->actingAs($intruder)->get(route('professional.patients.histories.edit', [$patient, $history]))->assertForbidden();
    }

    public function test_clinical_evolution_is_added_to_patient_timeline(): void
    {
        $user = $this->professional();
        $patient = Patient::factory()->for($user->professional)->create();
        $this->actingAs($user)->post(route('professional.patients.histories.store', $patient), ['entry_date' => '2026-08-21', 'title' => 'Segunda sesión', 'notes' => 'Menor dolor y mejor movilidad.'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('clinical_histories', ['patient_id' => $patient->id, 'title' => 'Segunda sesión']);
        $this->actingAs($user)->get(route('professional.patients.show', $patient))->assertOk();
    }

    public function test_evaluation_can_be_soft_deleted(): void
    {
        $user = $this->professional();
        $patient = Patient::factory()->for($user->professional)->create();
        $evaluation = $patient->evaluations()->create(['evaluation_date' => now(), 'reason' => 'Inicial']);
        $this->actingAs($user)->delete(route('professional.patients.evaluations.destroy', [$patient, $evaluation]))->assertSessionHasNoErrors();
        $this->assertSoftDeleted($evaluation);
    }
}

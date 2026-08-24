<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    private function professionalUser(): User
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->professional()->create(['first_name' => 'Profesional', 'last_name' => 'Prueba']);
        $user->assignRole('professional');

        return $user;
    }

    public function test_professional_can_create_update_and_archive_a_patient(): void
    {
        $user = $this->professionalUser();
        $payload = [
            'first_name' => 'Abigail', 'last_name' => 'Pérez', 'birth_date' => '1995-05-10',
            'occupation' => 'Diseñadora', 'physical_activity' => 'Running', 'sedentary_hours' => 8,
            'sleep_hours' => 7.5, 'food_quality' => 'good', 'injury_history' => 'Esguince previo',
            'medications' => null, 'notes' => 'Primera consulta',
        ];

        $this->actingAs($user)->post(route('professional.patients.store'), $payload)
            ->assertSessionHasNoErrors();

        $patient = Patient::firstOrFail();
        $this->assertTrue($patient->professional->is($user->professional));

        $this->actingAs($user)->patch(route('professional.patients.update', $patient), [
            ...$payload, 'occupation' => 'Arquitecta',
        ])->assertRedirect(route('professional.patients.show', $patient));
        $this->assertSame('Arquitecta', $patient->refresh()->occupation);

        $this->actingAs($user)->delete(route('professional.patients.destroy', $patient))
            ->assertRedirect(route('professional.patients.index'));
        $this->assertSoftDeleted($patient);
    }

    public function test_patient_age_is_calculated_and_not_persisted(): void
    {
        $user = $this->professionalUser();
        $patient = Patient::factory()->for($user->professional)->create(['birth_date' => now()->subYears(30)->toDateString()]);

        $this->assertSame(30, $patient->age);
        $this->assertFalse(array_key_exists('age', $patient->getAttributes()));
    }

    public function test_professional_cannot_access_another_professionals_patient_by_url(): void
    {
        $owner = $this->professionalUser();
        $intruder = $this->professionalUser();
        $patient = Patient::factory()->for($owner->professional)->create();

        $this->actingAs($intruder)->get(route('professional.patients.show', $patient))->assertForbidden();
        $this->actingAs($intruder)->get(route('professional.patients.edit', $patient))->assertForbidden();
        $this->actingAs($intruder)->patch(route('professional.patients.update', $patient), [
            'first_name' => 'Cambio', 'last_name' => 'Indebido',
        ])->assertForbidden();
        $this->actingAs($intruder)->delete(route('professional.patients.destroy', $patient))->assertForbidden();
        $this->assertNotSoftDeleted($patient);
    }

    public function test_patient_list_and_search_only_include_owned_patients(): void
    {
        $owner = $this->professionalUser();
        $other = $this->professionalUser();
        Patient::factory()->for($owner->professional)->create(['first_name' => 'Abigail', 'last_name' => 'Propia']);
        Patient::factory()->for($other->professional)->create(['first_name' => 'Abigail', 'last_name' => 'Ajena']);

        $this->actingAs($owner)->get(route('professional.patients.index', ['search' => 'Abigail']))
            ->assertOk()->assertSee('Propia')->assertDontSee('Ajena');
    }

    public function test_patient_data_is_validated(): void
    {
        $user = $this->professionalUser();

        $this->actingAs($user)->post(route('professional.patients.store'), [
            'first_name' => '', 'last_name' => '', 'birth_date' => now()->addDay()->toDateString(),
            'sedentary_hours' => 25, 'food_quality' => 'excellent',
        ])->assertSessionHasErrors(['first_name', 'last_name', 'birth_date', 'sedentary_hours', 'food_quality']);
    }
}

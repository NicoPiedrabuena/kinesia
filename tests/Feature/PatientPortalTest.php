<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientPortalTest extends TestCase
{
    use RefreshDatabase;

    private function setupAssignment(): array
    {
        $this->seed(RolePermissionSeeder::class);
        $professional = User::factory()->create();
        $professional->professional()->create(['first_name' => 'Pro', 'last_name' => 'Test']);
        $professional->assignRole('professional');
        $patientUser = User::factory()->create();
        $patientUser->assignRole('patient');
        $patient = Patient::factory()->for($professional->professional)->create(['user_id' => $patientUser->id]);
        $exercise = Exercise::query()->create(['name' => 'Sentadilla', 'category' => 'Fuerza', 'body_area' => 'Rodilla', 'active' => true]);
        $routine = $professional->professional->routines()->create(['name' => 'Rutina segura', 'status' => 'active', 'is_template' => false]);
        $day = $routine->days()->create(['name' => 'Lunes', 'position' => 1]);
        $entry = $day->exercises()->create(['exercise_id' => $exercise->id, 'position' => 1, 'sets' => 3, 'repetitions' => 12]);
        $assignment = $routine->assignments()->create(['patient_id' => $patient->id, 'start_date' => today(), 'status' => 'active']);

        return compact('patientUser', 'patient', 'entry', 'assignment');
    }

    public function test_patient_only_sees_own_assignment(): void
    {
        ['patientUser' => $user,'assignment' => $assignment] = $this->setupAssignment();
        $other = User::factory()->create();
        $other->assignRole('patient');
        $this->actingAs($user)->get(route('patient.routines.show', $assignment))->assertOk()->assertSee('Rutina segura');
        $this->actingAs($other)->get(route('patient.routines.show', $assignment))->assertForbidden();
    }

    public function test_patient_can_complete_an_exercise_and_submit_feedback(): void
    {
        ['patientUser' => $user,'entry' => $entry,'assignment' => $assignment] = $this->setupAssignment();
        $this->actingAs($user)->put(route('patient.routines.log', $assignment), ['routine_exercise_id' => $entry->id, 'status' => 'completed', 'scheduled_date' => today()->toDateString()])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('patient_exercise_logs', ['routine_assignment_id' => $assignment->id, 'status' => 'completed']);
        $this->actingAs($user)->post(route('patient.routines.feedback', $assignment), ['pain_before' => 4, 'pain_after' => 2, 'difficulty' => 'adequate', 'comment' => 'Bien'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('patient_feedback', ['routine_assignment_id' => $assignment->id, 'pain_before' => 4, 'pain_after' => 2]);
    }

    public function test_patient_cannot_log_an_exercise_from_another_routine(): void
    {
        ['patientUser' => $user,'assignment' => $assignment] = $this->setupAssignment();
        $foreignExercise = Exercise::query()->create(['name' => 'Otro', 'category' => 'Fuerza', 'body_area' => 'Cadera', 'active' => true]);
        $foreignRoutine = $assignment->routine->professional->routines()->create(['name' => 'Otra', 'status' => 'active', 'is_template' => false]);
        $day = $foreignRoutine->days()->create(['name' => 'Día', 'position' => 1]);
        $entry = $day->exercises()->create(['exercise_id' => $foreignExercise->id, 'position' => 1]);
        $this->actingAs($user)->put(route('patient.routines.log', $assignment), ['routine_exercise_id' => $entry->id, 'status' => 'completed', 'scheduled_date' => today()->toDateString()])->assertSessionHasErrors('routine_exercise_id');
    }
}

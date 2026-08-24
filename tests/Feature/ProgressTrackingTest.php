<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProgressTrackingTest extends TestCase
{
    use RefreshDatabase;

    private function scenario(): array
    {
        $this->seed(RolePermissionSeeder::class);
        $professional = User::factory()->create();
        $professional->professional()->create(['first_name' => 'Ana', 'last_name' => 'Pro']);
        $professional->assignRole('professional');
        $patientUser = User::factory()->create();
        $patientUser->assignRole('patient');
        $patient = Patient::factory()->for($professional->professional)->create(['user_id' => $patientUser->id, 'first_name' => 'Paz', 'last_name' => 'Paciente']);
        $exercise = Exercise::query()->create(['name' => 'Puente', 'category' => 'Fuerza', 'body_area' => 'Cadera', 'active' => true]);
        $routine = $professional->professional->routines()->create(['name' => 'Plan semanal', 'status' => 'active', 'is_template' => false]);
        $day = $routine->days()->create(['name' => 'Día 1', 'position' => 1]);
        $entry = $day->exercises()->create(['exercise_id' => $exercise->id, 'position' => 1]);
        $assignment = $routine->assignments()->create(['patient_id' => $patient->id, 'start_date' => today(), 'status' => 'active']);
        $assignment->logs()->create(['routine_exercise_id' => $entry->id, 'scheduled_date' => today(), 'status' => 'completed', 'completed_at' => now()]);
        $assignment->feedback()->create(['performed_at' => now(), 'pain_before' => 5, 'pain_after' => 2, 'difficulty' => 'adequate']);

        return compact('professional', 'patientUser');
    }

    public function test_professional_dashboard_and_tracking_show_owned_activity(): void
    {
        ['professional' => $professional] = $this->scenario();

        $this->actingAs($professional)->get(route('professional.dashboard'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Professional/Dashboard')->where('metrics.patients', 1)->where('metrics.completed_this_week', 1));
        $this->actingAs($professional)->get(route('professional.tracking'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Professional/Tracking/Index')->has('patients', 1)->where('patients.0.full_name', 'Paz Paciente')->where('patients.0.routine_assignments.0.completed_logs_count', 1));
    }

    public function test_patient_progress_is_calculated_from_own_logs(): void
    {
        ['patientUser' => $patientUser] = $this->scenario();

        $this->actingAs($patientUser)->get(route('patient.progress'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Patient/Progress')->where('summary.completed', 1)->where('summary.adherence', 100)->has('assignments', 1));
    }
}

<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\Patient;
use App\Models\Routine;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoutineTest extends TestCase
{
    use RefreshDatabase;

    private function professional(): User
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->professional()->create(['first_name' => 'Pro', 'last_name' => 'Test']);
        $user->assignRole('professional');

        return $user;
    }

    public function test_professional_can_create_a_routine_with_ordered_days_and_exercises(): void
    {
        $user = $this->professional();
        $exercise = Exercise::query()->create(['name' => 'Global', 'category' => 'Fuerza', 'body_area' => 'Rodilla', 'active' => true]);
        $this->actingAs($user)->post(route('professional.routines.store'), $this->payload($exercise->id))->assertSessionHasNoErrors();
        $routine = Routine::firstOrFail();
        $this->assertSame('Lunes', $routine->days->first()->name);
        $this->assertSame(3, $routine->days->first()->exercises->first()->sets);
    }

    public function test_professional_cannot_access_or_assign_another_professionals_routine(): void
    {
        $owner = $this->professional();
        $other = $this->professional();
        $routine = $owner->professional->routines()->create(['name' => 'Privada', 'status' => 'draft', 'is_template' => false]);
        $patient = Patient::factory()->for($other->professional)->create();
        $this->actingAs($other)->get(route('professional.routines.show', $routine))->assertForbidden();
        $this->actingAs($other)->post(route('professional.routines.assignments.store', $routine), ['patient_id' => $patient->id, 'start_date' => now()->toDateString(), 'status' => 'active'])->assertForbidden();
    }

    public function test_assignment_only_accepts_a_patient_owned_by_the_professional(): void
    {
        $user = $this->professional();
        $other = $this->professional();
        $routine = $user->professional->routines()->create(['name' => 'Rutina', 'status' => 'active', 'is_template' => false]);
        $own = Patient::factory()->for($user->professional)->create();
        $foreign = Patient::factory()->for($other->professional)->create();
        $data = ['start_date' => now()->toDateString(), 'status' => 'active'];
        $this->actingAs($user)->post(route('professional.routines.assignments.store', $routine), $data + ['patient_id' => $foreign->id])->assertSessionHasErrors('patient_id');
        $this->actingAs($user)->post(route('professional.routines.assignments.store', $routine), $data + ['patient_id' => $own->id])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('routine_assignments', ['routine_id' => $routine->id, 'patient_id' => $own->id]);
    }

    public function test_duplicate_is_independent_from_original(): void
    {
        $user = $this->professional();
        $exercise = Exercise::query()->create(['name' => 'Global', 'category' => 'Fuerza', 'body_area' => 'Rodilla', 'active' => true]);
        $this->actingAs($user)->post(route('professional.routines.store'), $this->payload($exercise->id));
        $original = Routine::firstOrFail();
        $this->actingAs($user)->post(route('professional.routines.duplicate', $original))->assertRedirect();
        $copy = Routine::query()->whereKeyNot($original->id)->firstOrFail();
        $copy->days()->first()->update(['name' => 'Martes']);
        $this->assertSame('Lunes', $original->days()->first()->name);
        $this->assertSame('Martes', $copy->days()->first()->name);
    }

    private function payload(int $exerciseId): array
    {
        return ['name' => 'LCA Semana 2', 'description' => 'Plan', 'objective' => 'Recuperación', 'start_date' => now()->toDateString(), 'end_date' => null, 'status' => 'active', 'is_template' => true, 'days' => [['name' => 'Lunes', 'exercises' => [['exercise_id' => $exerciseId, 'sets' => 3, 'repetitions' => 12, 'weight' => null, 'duration_seconds' => null, 'rest_seconds' => 60, 'instructions' => 'Sin dolor']]]]];
    }
}

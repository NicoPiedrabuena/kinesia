<?php

namespace Tests\Feature;

use App\Models\Exercise;
use App\Models\User;
use Database\Seeders\ExerciseSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExerciseTest extends TestCase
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

    public function test_library_contains_system_and_owned_exercises_but_not_other_private_exercises(): void
    {
        $owner = $this->professionalUser();
        $other = $this->professionalUser();
        $this->seed(ExerciseSeeder::class);
        $owner->professional->exercises()->create($this->payload(['name' => 'Ejercicio propio']));
        $other->professional->exercises()->create($this->payload(['name' => 'Ejercicio ajeno']));

        $this->actingAs($owner)->get(route('professional.exercises.index'))
            ->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('exercises.data', function ($exercises) {
                $names = collect($exercises)->pluck('name');

                return $names->contains('Puente de glúteos')
                    && $names->contains('Ejercicio propio')
                    && ! $names->contains('Ejercicio ajeno');
            }));
    }

    public function test_professional_can_create_update_and_delete_an_owned_exercise_with_private_image(): void
    {
        Storage::fake('local');
        $user = $this->professionalUser();
        $payload = $this->payload(['image' => UploadedFile::fake()->image('puente.jpg')]);

        $this->actingAs($user)->post(route('professional.exercises.store'), $payload)->assertSessionHasNoErrors();
        $exercise = Exercise::firstOrFail();
        $media = $exercise->media()->firstOrFail();
        Storage::disk('local')->assertExists($media->path);

        $this->actingAs($user)->patch(route('professional.exercises.update', $exercise), $this->payload(['name' => 'Nombre actualizado']))
            ->assertRedirect(route('professional.exercises.show', $exercise));
        $this->assertSame('Nombre actualizado', $exercise->refresh()->name);

        $this->actingAs($user)->delete(route('professional.exercises.destroy', $exercise))->assertRedirect(route('professional.exercises.index'));
        $this->assertDatabaseMissing('exercises', ['id' => $exercise->id]);
        Storage::disk('local')->assertMissing($media->path);
    }

    public function test_professional_cannot_access_another_professionals_exercise_or_change_a_system_exercise(): void
    {
        $owner = $this->professionalUser();
        $intruder = $this->professionalUser();
        $private = $owner->professional->exercises()->create($this->payload());
        $system = Exercise::query()->create($this->payload(['name' => 'Global']));

        $this->actingAs($intruder)->get(route('professional.exercises.show', $private))->assertForbidden();
        $this->actingAs($intruder)->get(route('professional.exercises.edit', $private))->assertForbidden();
        $this->actingAs($intruder)->patch(route('professional.exercises.update', $private), $this->payload())->assertForbidden();
        $this->actingAs($intruder)->delete(route('professional.exercises.destroy', $private))->assertForbidden();
        $this->actingAs($intruder)->get(route('professional.exercises.show', $system))->assertOk();
        $this->actingAs($intruder)->get(route('professional.exercises.edit', $system))->assertForbidden();
        $this->actingAs($intruder)->delete(route('professional.exercises.destroy', $system))->assertForbidden();
    }

    public function test_library_filters_by_search_category_body_area_origin_and_status(): void
    {
        $user = $this->professionalUser();
        $user->professional->exercises()->create($this->payload(['name' => 'Activo propio']));
        $user->professional->exercises()->create($this->payload(['name' => 'Inactivo propio', 'active' => false]));
        Exercise::query()->create($this->payload(['name' => 'Global distinto', 'category' => 'Movilidad']));

        $this->actingAs($user)->get(route('professional.exercises.index', [
            'search' => 'Activo', 'category' => 'Fortalecimiento', 'body_area' => 'Cadera', 'origin' => 'mine', 'status' => 'active',
        ]))->assertOk()->assertSee('Activo propio')->assertDontSee('Inactivo propio')->assertDontSee('Global distinto');
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Puente', 'category' => 'Fortalecimiento', 'body_area' => 'Cadera',
            'description' => 'Descripción', 'instructions' => 'Instrucciones', 'active' => true,
        ], $overrides);
    }
}

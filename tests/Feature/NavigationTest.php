<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_professional_navigation_routes_are_available(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->professional()->create(['first_name' => 'Profesional', 'last_name' => 'Prueba']);
        $user->assignRole('professional');

        foreach (['agenda', 'appointments.index', 'patients.index', 'evaluations', 'evolutions', 'exercises.index', 'routines.index', 'tracking'] as $section) {
            $this->actingAs($user)->get(route("professional.$section"))->assertOk();
        }
    }

    public function test_patient_navigation_routes_are_available(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('patient');

        foreach (['routines.index', 'calendar', 'progress', 'professional'] as $section) {
            $this->actingAs($user)->get(route("patient.$section"))->assertOk();
        }
    }
}

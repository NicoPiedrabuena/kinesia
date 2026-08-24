<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AreaAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_application_areas(): void
    {
        $this->get('/professional')->assertRedirect('/login');
        $this->get('/patient')->assertRedirect('/login');
    }

    public function test_roles_are_isolated_between_application_areas(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $professional = User::factory()->create();
        $professional->assignRole('professional');
        $patient = User::factory()->create();
        $patient->assignRole('patient');

        $this->actingAs($professional)->get('/professional')->assertOk();
        $this->actingAs($professional)->get('/patient')->assertForbidden();
        $this->actingAs($patient)->get('/patient')->assertOk();
        $this->actingAs($patient)->get('/professional')->assertForbidden();
        $this->actingAs($patient)->get('/profile')->assertForbidden();
    }
}

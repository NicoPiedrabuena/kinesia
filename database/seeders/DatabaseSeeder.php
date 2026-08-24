<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);
        $this->call(ExerciseSeeder::class);

        $user = User::factory()->create([
            'name' => 'Profesional Demo',
            'email' => 'test@example.com',
        ]);

        $user->professional()->create([
            'first_name' => 'Profesional',
            'last_name' => 'Demo',
            'specialty' => 'Kinesiología',
        ]);
        $user->assignRole('professional');
    }
}

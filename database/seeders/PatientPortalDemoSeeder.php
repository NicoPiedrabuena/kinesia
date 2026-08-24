<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PatientPortalDemoSeeder extends Seeder
{
    public function run(): void
    {
        $professionalUser = User::query()->where('email', 'admin@admin.com')->first();
        if (! $professionalUser?->professional) {
            return;
        }

        $user = User::query()->updateOrCreate(['email' => 'paciente@demo.com'], ['name' => 'Abigail Demo', 'password' => Hash::make('password'), 'email_verified_at' => now()]);
        $user->syncRoles(['patient']);
        $patient = Patient::withTrashed()->updateOrCreate(['user_id' => $user->id], ['professional_id' => $professionalUser->professional->id, 'first_name' => 'Abigail', 'last_name' => 'Demo']);
        if ($patient->trashed()) {
            $patient->restore();
        }
        if ($patient->routineAssignments()->exists()) {
            return;
        }

        $exercise = Exercise::query()->where('active', true)->first();
        if (! $exercise) {
            return;
        }
        $routine = $professionalUser->professional->routines()->create(['name' => 'Rehabilitación de rodilla', 'objective' => 'Recuperar movilidad y fuerza sin superar dolor 3/10', 'status' => 'active', 'is_template' => false, 'start_date' => today()]);
        $day = $routine->days()->create(['name' => 'Rutina de hoy', 'position' => 1]);
        $day->exercises()->create(['exercise_id' => $exercise->id, 'position' => 1, 'sets' => 3, 'repetitions' => 12, 'rest_seconds' => 60, 'instructions' => 'Realizá el movimiento de forma lenta y no superes dolor 3/10.']);
        $routine->assignments()->create(['patient_id' => $patient->id, 'start_date' => today(), 'status' => 'active']);
    }
}

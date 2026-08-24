<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $exercises = [
            ['name' => 'Puente de glúteos', 'category' => 'Fortalecimiento', 'body_area' => 'Cadera', 'description' => 'Activación de glúteos y cadena posterior.', 'instructions' => 'Acostarse boca arriba, flexionar rodillas y elevar la pelvis sin arquear la zona lumbar.'],
            ['name' => 'Movilidad cervical activa', 'category' => 'Movilidad', 'body_area' => 'Cuello', 'description' => 'Movilidad suave en rangos sin dolor.', 'instructions' => 'Realizar flexión, extensión y rotaciones lentas, sin compensar con el tronco.'],
            ['name' => 'Sentadilla asistida', 'category' => 'Funcional', 'body_area' => 'Miembro inferior', 'description' => 'Patrón funcional con apoyo estable.', 'instructions' => 'Tomarse de un apoyo, llevar la cadera atrás y volver manteniendo rodillas alineadas.'],
            ['name' => 'Retracción escapular', 'category' => 'Control motor', 'body_area' => 'Hombro', 'description' => 'Control de cintura escapular.', 'instructions' => 'Acercar suavemente las escápulas sin elevar los hombros y sostener.'],
        ];

        foreach ($exercises as $exercise) {
            Exercise::query()->updateOrCreate(['professional_id' => null, 'name' => $exercise['name']], $exercise + ['active' => true]);
        }
    }
}

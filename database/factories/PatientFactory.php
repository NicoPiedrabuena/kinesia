<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\Professional;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Patient> */
class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'professional_id' => Professional::factory(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'birth_date' => fake()->dateTimeBetween('-80 years', '-12 years'),
            'occupation' => fake()->jobTitle(),
            'food_quality' => fake()->randomElement(['very_good', 'good', 'regular', 'bad', 'very_bad']),
        ];
    }
}

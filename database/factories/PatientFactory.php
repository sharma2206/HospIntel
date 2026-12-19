<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'uhid' => fake()->unique()->bothify('UHID-########'),
            'given_name' => 'Synthetic',
            'family_name' => fake()->unique()->bothify('Patient-####-????'),
            'birth_date' => '1990-01-01',
            'sex' => 'unknown',
            'status' => 'active',
        ];
    }
}

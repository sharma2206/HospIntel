<?php

namespace Database\Factories;

use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    protected $model = Doctor::class;

    public function definition(): array
    {
        return [
            'doctor_code' => fake()->unique()->bothify('DR-####-????'),
            'display_name' => 'Synthetic Practitioner',
            'status' => 'active',
        ];
    }
}

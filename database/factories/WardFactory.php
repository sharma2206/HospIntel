<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Facility;
use App\Models\Ward;
use Illuminate\Database\Eloquent\Factories\Factory;

class WardFactory extends Factory
{
    protected $model = Ward::class;

    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'department_id' => Department::factory(),
            'code' => fake()->unique()->bothify('WRD-####-????'),
            'name' => 'Synthetic Ward',
            'status' => 'active',
        ];
    }
}

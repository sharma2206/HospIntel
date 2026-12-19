<?php

namespace Database\Factories;

use App\Models\LabTest;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class LabTestFactory extends Factory
{
    protected $model = LabTest::class;

    public function definition(): array
    {
        return [
            'service_id' => Service::factory(),
            'code' => fake()->unique()->bothify('LAB-####-????'),
            'name' => 'Synthetic Laboratory Test',
            'status' => 'active',
        ];
    }
}

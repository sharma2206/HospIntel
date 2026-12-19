<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\RadiologyModality;
use Illuminate\Database\Eloquent\Factories\Factory;

class RadiologyModalityFactory extends Factory
{
    protected $model = RadiologyModality::class;

    public function definition(): array
    {
        return [
            'facility_id' => Facility::factory(),
            'code' => fake()->unique()->bothify('RAD-####-????'),
            'name' => 'Synthetic Modality',
            'status' => 'active',
        ];
    }
}

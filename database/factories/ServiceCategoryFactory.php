<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceCategoryFactory extends Factory
{
    protected $model = ServiceCategory::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('SC-####-????'),
            'name' => 'Synthetic Service Category',
            'status' => 'active',
        ];
    }
}

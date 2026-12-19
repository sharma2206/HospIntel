<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'service_category_id' => ServiceCategory::factory(),
            'department_id' => Department::factory(),
            'code' => fake()->unique()->bothify('SVC-####-????'),
            'name' => 'Synthetic Service',
            'status' => 'active',
        ];
    }
}

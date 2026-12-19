<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        return [
            'name' => 'Synthetic Hospital Group',
            'slug' => fake()->unique()->slug(),
            'code' => fake()->unique()->bothify('TEST-####-????'),
            'status' => 'active',
        ];
    }
}

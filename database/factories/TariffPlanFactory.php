<?php

namespace Database\Factories;

use App\Models\TariffPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

class TariffPlanFactory extends Factory
{
    protected $model = TariffPlan::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('TAR-####-????'),
            'name' => 'Synthetic Tariff',
            'currency' => 'INR',
            'status' => 'active',
        ];
    }
}

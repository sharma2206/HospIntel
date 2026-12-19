<?php

namespace Database\Factories;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentMethodFactory extends Factory
{
    protected $model = PaymentMethod::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('PM-####-????'),
            'name' => 'Synthetic Payment Method',
            'status' => 'active',
        ];
    }
}

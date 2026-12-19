<?php

namespace Database\Factories;

use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

class VendorFactory extends Factory
{
    protected $model = Vendor::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('VND-####-????'),
            'name' => 'Synthetic Vendor',
            'status' => 'active',
        ];
    }
}

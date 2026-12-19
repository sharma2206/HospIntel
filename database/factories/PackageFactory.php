<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFactory extends Factory
{
    protected $model = Package::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('PKG-####-????'),
            'name' => 'Synthetic Package',
            'price' => '2500.0000',
            'status' => 'active',
        ];
    }
}

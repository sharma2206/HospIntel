<?php

namespace Database\Factories;

use App\Models\MedicineGeneric;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineGenericFactory extends Factory
{
    protected $model = MedicineGeneric::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('Synthetic Generic-####-????'),
        ];
    }
}

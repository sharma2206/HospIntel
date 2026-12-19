<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\UnitOfMeasure;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition(): array
    {
        return [
            'item_category_id' => ItemCategory::factory(),
            'unit_of_measure_id' => UnitOfMeasure::factory(),
            'code' => fake()->unique()->bothify('ITM-####-????'),
            'name' => 'Synthetic Item',
            'status' => 'active',
        ];
    }
}

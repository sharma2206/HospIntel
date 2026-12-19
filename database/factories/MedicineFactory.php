<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Medicine;
use App\Models\MedicineGeneric;
use Illuminate\Database\Eloquent\Factories\Factory;

class MedicineFactory extends Factory
{
    protected $model = Medicine::class;

    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'medicine_generic_id' => MedicineGeneric::factory(),
            'strength' => '10 mg',
            'dosage_form' => 'tablet',
        ];
    }
}

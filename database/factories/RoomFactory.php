<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\Ward;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'ward_id' => Ward::factory(),
            'code' => fake()->unique()->bothify('RM-####-????'),
            'name' => 'Synthetic Room',
            'status' => 'active',
        ];
    }
}

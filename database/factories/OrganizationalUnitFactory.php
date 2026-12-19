<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrganizationalUnitFactory extends Factory
{
    protected $model = OrganizationalUnit::class;

    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'code' => fake()->unique()->bothify('UNIT-####-????'),
            'name' => 'Synthetic Hospital',
            'status' => 'active',
        ];
    }
}

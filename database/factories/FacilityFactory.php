<?php

namespace Database\Factories;

use App\Models\Facility;
use App\Models\Organization;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        return [
            'organization_id' => fn () => Organization::create([
                'name' => 'Synthetic Organization',
                'code' => fake()->unique()->bothify('ORG-####-????'),
            ])->id,
            'organizational_unit_id' => fn (array $attributes) => OrganizationalUnit::create([
                'organization_id' => $attributes['organization_id'],
                'name' => 'Synthetic Hospital',
                'code' => fake()->unique()->bothify('UNIT-####-????'),
            ])->id,
            'name' => 'Synthetic Facility',
            'code' => fake()->unique()->bothify('FAC-####-????'),
        ];
    }
}

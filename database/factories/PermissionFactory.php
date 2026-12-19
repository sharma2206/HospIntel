<?php

namespace Database\Factories;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;

class PermissionFactory extends Factory
{
    protected $model = Permission::class;

    public function definition(): array
    {
        return [
            'module' => 'testing',
            'name' => fake()->unique()->bothify('Synthetic Permission-####-????'),
            'code' => fake()->unique()->bothify('permission-####-????'),
            'action' => 'read',
        ];
    }
}

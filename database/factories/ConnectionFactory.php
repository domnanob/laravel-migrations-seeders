<?php

namespace Database\Factories;

use App\Models\Connection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Connection>
 */
class ConnectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'who_id' => fn (array $attributes) => User::find($attributes['id'] ?? $this->faker->numberBetween(1, 10)),
            'whom_id' => fn (array $attributes) => User::find($attributes['id'] ?? $this->faker->numberBetween(1, 10)),
            'accepted_at' => $this->faker->dateTimeThisYear(),
        ];
    }
}

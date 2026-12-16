<?php

namespace Database\Factories;

use App\Models\ChatGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChatGroup>
 */
class ChatGroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'created_by' =>fn (array $attributes) => User::find($attributes['id'] ?? $this->faker->numberBetween(1, 10)),
        ];
    }
}

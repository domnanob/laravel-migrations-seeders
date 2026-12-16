<?php

namespace Database\Factories;

use App\Models\ChatGroup;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "content" => $this->faker->sentence(),
            "chat_group_id" => fn (array $attributes) => ChatGroup::find($attributes['id'] ?? $this->faker->numberBetween(1, 2)),
            "sender_id" => fn (array $attributes) => $this->faker->numberBetween(1, 10),
        ];
    }
}

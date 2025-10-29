<?php

namespace Database\Factories;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Message>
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
        $chat = Chat::inRandomOrder()->first();
        return [
            'chat_id' => $chat->id,
            'user_id' => $chat->users()->inRandomOrder()->first()->id,
            'message' => fake()->realTextBetween(50, 200)
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Chat>
 */
class ChatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /**
         * type [1:direct]
         */
        return [
            'type' => 1
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Chat $chat) {
           $users = User::inRandomOrder()->take(2)->pluck('id'); 
           $chat->users()->attach($users);
        });
    }
}

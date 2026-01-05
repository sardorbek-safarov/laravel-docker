<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=> fake()->text(20),
            'description'=> fake()->text(150),
            'image' => fake()->imageUrl(640, 480, 'cats', true),
            'is_published'=> fake()->boolean(),
            'author_id'=> \App\Models\User::factory(),
        ];
    }
}

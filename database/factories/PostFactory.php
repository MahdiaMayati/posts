<?php

namespace Database\Factories;
namespace App\Models;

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

            'user_id' => User::inRandomOrder()->first()->id, 
            
            'title' => fake()->sentence(5),
            'content' => fake()->paragraphs(3, true), 
            'image' => null, 
        ];
    }
}

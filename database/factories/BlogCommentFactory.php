<?php

namespace Database\Factories;

use App\Models\Blog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogComment>
 */
class BlogCommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'blog_id' => Blog::inRandomOrder()->first()?->id ?? Blog::factory(),
            'name' => fake()->name(),
            'content' => fake()->paragraph(),
        ];
    }
}
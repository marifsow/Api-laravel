<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3, 6),
            'content' => fake()->paragraphs(3, true),
            'visibility' => fake()->randomElement(['public', 'private']),
            'allow_comments' => fake()->boolean(80), // 80% de chance d'autoriser les commentaires
            'scheduled_at' => fake()->optional(0.2)->dateTimeBetween('now', '+1 week'), // 20% de chance d'être programmé
        ];
    }

    /**
     * Indicate that the article is public.
     */
    public function public(): static
    {
        return $this->state(fn (array $attributes) => [
            'visibility' => 'public',
        ]);
    }

    /**
     * Indicate that the article is private.
     */
    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'visibility' => 'private',
        ]);
    }

    /**
     * Indicate that the article allows comments.
     */
    public function allowComments(): static
    {
        return $this->state(fn (array $attributes) => [
            'allow_comments' => true,
        ]);
    }

    /**
     * Indicate that the article does not allow comments.
     */
    public function noComments(): static
    {
        return $this->state(fn (array $attributes) => [
            'allow_comments' => false,
        ]);
    }

    /**
     * Indicate that the article is scheduled for future publication.
     */
    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+1 month'),
        ]);
    }
}

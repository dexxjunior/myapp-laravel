<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Game>
 */
class GameFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $genres = ['Action', 'RPG', 'Stratégie', 'Aventure', 'Puzzle', 'Sport', 'Simulation', 'Horreur'];
        $platforms = ['PC', 'PS5', 'Xbox Series X', 'Nintendo Switch', 'Mobile'];

        return [
            'title' => $this->faker->unique()->words(3, true),
            'description' => $this->faker->paragraphs(3, true),
            'platform' => $this->faker->randomElement($platforms),
            'release_year' => $this->faker->year(),
            'genre' => $this->faker->randomElement($genres),
            'developer' => $this->faker->company(),
            'publisher' => $this->faker->company(),
            'price' => $this->faker->randomFloat(2, 9.99, 69.99),
            'rating' => $this->faker->randomFloat(2, 5, 10),
            'reviews_count' => $this->faker->numberBetween(0, 100),
            'image_url' => $this->faker->imageUrl(400, 300),
            'cover_image_url' => 'https://via.placeholder.com/400x600?text=' . urlencode($this->faker->words(2, true)),
            'is_featured' => $this->faker->boolean(20),
        ];
    }
}

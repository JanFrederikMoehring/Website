<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gallery = fake()->unique()->city();

        return [
            'gallery_name' => $gallery,
            'gallery_slug' => Str::slug($gallery),
            'user_id' => User::factory(),
        ];
    }
}

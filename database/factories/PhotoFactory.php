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
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $photo = fake()->unique()->city();

        $uuid = Str::uuid();

        return [
            'user_id' => User::factory(),
            'gallery_id' => random_int(1, 999),
            'uuid_name' => $uuid . '.jpg',
            'original_name' => $photo,
            'cover_name' => $uuid . '_cover.jpg',
            'mime_type' => 'image/jpeg',
            'file_size' => random_int(100, 999) . ' KB',
            'path' => 'Images/' . $uuid . '.jpg',
        ];
    }
}

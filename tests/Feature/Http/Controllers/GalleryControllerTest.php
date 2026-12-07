<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Gallery;
use App\Models\User;
use Tests\TestCase;

class GalleryControllerTest extends TestCase
{
    public function testLoginControllerReturnsView(): void
    {
        $user = User::factory()->create();

        $gallery = Gallery::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)->get(route('gallery', ['gallery' => $gallery]))->assertOk();
    }
}

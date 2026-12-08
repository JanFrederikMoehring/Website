<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Gallery;
use App\Models\User;
use Tests\TestCase;

class DeleteGalleryControllerTest extends TestCase
{
    public function testAssertOk(): void
    {
        $user = User::factory()->create();

        $gallery = Gallery::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)->get(route('delete.gallery', ['gallery' => $gallery]))->assertRedirectToRoute('gallery.overview');
    }

    public function testNoTrueGalleryShowsNotFound(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('delete.gallery', ['gallery' => 'Hallo']))->assertNotFound();
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Gallery;
use App\Models\Photo;
use App\Models\User;
use Tests\TestCase;

class GalleryOverviewControllerTest extends TestCase
{
    public function testAssertOk(): void
    {
        $user = User::factory()->create();

        $gallery = Gallery::factory()->create();

        $photo = Photo::factory()->create();

        $this->actingAs($user)->get(route('gallery.overview', ['galleries' => $gallery, 'photos' => $photo]))->assertOk();
    }
}

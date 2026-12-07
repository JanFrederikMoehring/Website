<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Photo;
use App\Models\User;
use Tests\TestCase;

class PhotoOriginalControllerTest extends TestCase
{
    public function testPhotoDoesntExistGivesNotFound(): void
    {
        $user = User::factory()->create();

        $photo = Photo::factory()->create();

        $this->actingAs($user)->get(route('original.photos', ['photo' => $photo]))->assertNotFound();
    }
}

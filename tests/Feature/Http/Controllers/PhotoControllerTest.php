<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Photo;
use App\Models\User;
use Tests\TestCase;

class PhotoControllerTest extends TestCase
{
    public function testAssertOk(): void
    {
        $user = User::factory()->create();

        /** @var Photo $photo */
        $photo = Photo::factory()->create();

        $this->actingAs($user)->get(route('photos', ['photo' => $photo->uuid_name]))->assertOk()->assertViewIs('photo');
    }
}

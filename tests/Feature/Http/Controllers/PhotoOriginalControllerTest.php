<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoOriginalControllerTest extends TestCase
{
    public function testAssertOk(): void
    {
        $user = User::factory()->create();

        /** @var Photo $photo */
        $photo = Photo::factory()->create([
            'user_id' => $user->id,
        ]);

        Storage::fake('local');
        Storage::disk('local')->put($photo->path, 'fake image content');

        $this->actingAs($user)->get(route('original.photos', ['photo' => $photo->uuid_name]))->assertOk();
    }

    public function testPhotoDoesntExistGivesNotFound(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('original.photos', ['photo' => 'Hello']))->assertNotFound();
    }

    public function testPhotoDoesntBelongToUserForbidden(): void
    {
        $user = User::factory()->create();

        /** @var Photo $photo */
        $photo = Photo::factory()->create();

        $this->actingAs($user)->get(route('original.photos', ['photo' => $photo->uuid_name]))->assertForbidden();
    }
}

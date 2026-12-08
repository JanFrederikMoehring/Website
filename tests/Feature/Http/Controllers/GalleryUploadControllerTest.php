<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Gallery;
use App\Models\User;
use Tests\TestCase;

class GalleryUploadControllerTest extends TestCase
{
    public function testAssertOk(): void
    {
        $user = User::factory()->create();

        $gallery = Gallery::factory()->create([
            'user_id' => $user->id
        ]);

        $this->actingAs($user)->post(route('uploads', ['gallery' => $gallery]))->assertRedirectBack();
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Tests\TestCase;

class MakeGalleryControllerTest extends TestCase
{
    public function testAssertOk(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('make.gallery'))->assertRedirectBack();
    }
}

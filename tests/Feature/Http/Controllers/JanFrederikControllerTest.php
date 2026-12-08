<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Tests\TestCase;

class JanFrederikControllerTest extends TestCase
{
    public function testJanFrederikReturnsOk(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('jan-frederik'))->assertOk()->assertViewIs('jan-frederik');
    }
}

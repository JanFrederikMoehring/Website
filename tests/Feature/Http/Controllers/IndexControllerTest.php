<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndexControllerTest extends TestCase
{

    public function testNotLoggedInRedirectsToLoginPage(): void
    {
        $this->get(route('index'))->assertRedirectToRoute('login');
    }

    public function testLoggedInUsersCanViewWelcomePage(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('index'))->assertOk()->assertViewIs('welcome');
    }

}

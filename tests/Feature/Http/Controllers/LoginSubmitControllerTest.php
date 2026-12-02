<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use Tests\TestCase;

class LoginSubmitControllerTest extends TestCase
{
    public function testWhenUserLogsInGetsLoggedIn(): void
    {
        $user = User::factory()->create();

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirectToRoute('jan-frederik');

        $this->assertAuthenticatedAs($user);

    }

}

<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginSubmitControllerTest extends TestCase
{
    /**
     * @return array<array<string>>
     */
    public static function emailProvider(): array
    {
        return [
            ['wrongEmail'],
            [''],
            ['@mail.de'],
        ];
    }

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

    #[DataProvider('emailProvider')]
    public function testEmailAndPasswordIsNotValid(string $emailProvider): void
    {
        $this->post(route('login.attempt'), [
            'email' => $emailProvider,
            'password' => 'password',
        ])->assertRedirectBackWithErrors('email')->assertSessionMissingInput('password');
    }

    public function testCredentialsAreWrong(): void
    {
        $this->post(route('login.attempt'), [
            'email' => 'test@test',
            'password' => 'password',
        ])->assertRedirectBackWithErrors('credential')->assertSessionMissingInput('password');
    }
}

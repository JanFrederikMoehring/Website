<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Webmozart\Assert\Assert;

class LoginSubmitController
{
    /**
     * Handle an authentication attempt.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);
        } catch (ValidationException) {
            return back()->withErrors([
                'email' => 'You have to enter a valid email and password',
            ])->onlyInput('email');
        }

        $credentialsArray = Assert::isArray($credentials, 'The credentials must be an array');

        if (Auth::attempt($credentialsArray)) {
            $request->session()->regenerate();

            return redirect()->intended('jan-frederik');
        }

        return back()->withErrors([
            'credential' => 'Your credentials are wrong',
        ])->onlyInput('email');
    }
}

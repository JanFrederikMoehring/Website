<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Webmozart\Assert\Assert;

class LoginController extends Controller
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
        } catch (\Illuminate\Validation\ValidationException) {
            return back()->withErrors([
                'email' => 'Your have to enter a valid email and password',
            ])->onlyInput('email');
        }

        // if (isArray($credentials) === array);

        $credentialsArray = Assert::isArray($credentials, 'The credentials must be an array');

        if (Auth::attempt($credentialsArray)) {
            $request->session()->regenerate();

            return redirect()->intended('jan-frederik');
        }

        return back()->withErrors([
            'email' => 'Your credentials are wrong',
        ])->onlyInput('email');
    }
}

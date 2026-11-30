<?php

declare(strict_types=1);

namespace App\Helper;

use App\Models\User;

class Auth
{
    public static function getUser(): User
    {
        return self::findUser() ?? throw new \RuntimeException('User is not logged in');
    }

    public static function findUser(): ?User
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user === null) {
            return null;
        }

        if ($user instanceof User) {
            return $user;
        }

        throw new \Exception('Hilfe, das sollte niemals passieren');
    }
}

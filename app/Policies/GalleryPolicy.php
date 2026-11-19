<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Gallery;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GalleryPolicy
{
    public function view(User $user, Gallery $gallery): Response
    {
        return $gallery->user_id === $user->id ? Response::allow() : Response::denyAsNotFound();
    }
}

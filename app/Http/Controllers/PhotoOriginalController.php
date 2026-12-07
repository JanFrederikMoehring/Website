<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PhotoOriginalController
{
    public function __invoke(string $filename): Response
    {
        // dd('Hello');

        $image = DB::table('photos')
            ->where('uuid_name', $filename)
            ->orWhere('cover_name', $filename)
            ->firstOrFail();

        if ($image->user_id !== Auth::id()) {
            abort(403);
        }

        return Storage::disk('local')->response('Images/' . $filename);
    }
}

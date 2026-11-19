<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PhotoOriginalController
{
    public function __invoke($filename)
    {
        $image = DB::table('photos')
            ->where('uuid_name', $filename)
            ->orWhere('cover_name', $filename)
            ->get();

        $userId = DB::table('photos')
            ->where('uuid_name', $filename)
            ->orWhere('cover_name', $filename)
            ->value('user_id');

        if ($image->isEmpty()) {
            abort(404);
        }

        if ((int) $userId !== Auth::id()) {
            return back()->withErrors([
                'photo' => 'Youre not allowed to see this photo',
            ]);
        }

        return Storage::disk('local')->response('Images/' . $filename);
    }
}

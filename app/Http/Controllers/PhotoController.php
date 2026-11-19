<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PhotoController
{
    public function __invoke()
    {
        $photos = DB::table('photos')
            ->where('uuid_name', basename(request()->url()))
            ->first();

        return view('photo', [
            'photo' => $photos,
        ]);
    }
}

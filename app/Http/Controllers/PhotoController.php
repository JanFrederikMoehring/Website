<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PhotoController
{
    public function __invoke($filename)
    {
        $image = DB::table('photos')
            ->where('uuid_name', $filename)
            ->get();

        $owner = DB::table('photos')
            ->where('uuid_name', $filename)
            ->value('owner');


        if ($image->isNotEmpty() && $owner === Auth::getUser()->name) {
            return Storage::disk('local')->response('Images/' . $filename);
        } else {
            return 'The image you searched for is not available';
        }

    }
}

<?php

namespace App\Http\Controllers;

use App\Helper\Auth;
use Illuminate\Support\Facades\DB;

class GalleryController
{
    public function __invoke()
    {

        $galleryUserID =
            DB::table('galleries')
                ->where('id', basename(request()->url()))
                ->value('user_id');

        if (Auth::getUser()->id !== (int) $galleryUserID) {
            abort(403);
        }

        return view('gallery');

    }

}

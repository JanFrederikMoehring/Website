<?php

namespace App\Http\Controllers\ShareLink;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SharePhotoOriginalController
{
    public function __invoke(Request $request)
    {

        $photo = basename($request->url());

        $image = DB::table('photos')
            ->where('uuid_name', $photo)
            ->orWhere('cover_name', $photo)
            ->get();



        if ($image->isEmpty()) {
            abort(404);
        }

        return Storage::disk('local')->response('Images/' . $photo);

    }
}

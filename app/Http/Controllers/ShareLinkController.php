<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ShareLinkController
{
    public function __invoke(Request $request, string $shareLinkUuid, Gallery $gallery) {

        $photos =
            DB::table('photos')
                ->where('share_link_uuid', $shareLinkUuid)
                ->first();


        if ($photos !== null) {
            return view('photo', [
                'photo' => $photos
            ]);
        }

        $gallery = Gallery::where('share_link_uuid', $shareLinkUuid)->first();

        if ($gallery !== null) {
            return view('gallery', [
                'gallery' => $gallery,
                'photos' => $gallery->photos()->paginate(perPage: 2)]);
        }

        abort(404);

    }
}

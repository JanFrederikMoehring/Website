<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Support\Facades\DB;

class GenerateCoverController
{
    public function __invoke(Gallery $gallery)
    {
        $galleryID = $gallery->id;

        $photos =
        DB::table('photos')
            ->where('gallery_id', $galleryID)
            ->get();

        $photoCount = count($photos);

        return view('gallerycover', [
            'gallery' => $gallery]);
    }
}

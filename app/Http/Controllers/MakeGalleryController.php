<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Helper\Auth;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MakeGalleryController
{
    public function __invoke(Request $request): \Illuminate\Http\RedirectResponse
    {
        $galleryName = $request->string('gallery')->trim()->toString();

        $galleryExisting = DB::table('galleries')
            ->where('gallery_name', $galleryName)
            ->exists();

        if ($galleryExisting === true) {
            return back()->withErrors(['gallery' => 'This Gallery Name is not available']);
        }

        $gallerySlug = Str::slug($galleryName);

        $userID = Auth::getUser()->id;

        $gallery = new Gallery();

        $gallery->gallery_name = $galleryName;
        $gallery->gallery_slug = $gallerySlug;
        $gallery->user_id = $userID;

        $gallery->save();

        return redirect()->back();
    }
}

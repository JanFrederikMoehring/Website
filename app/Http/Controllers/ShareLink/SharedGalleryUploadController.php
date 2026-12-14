<?php

declare(strict_types=1);

namespace App\Http\Controllers\ShareLink;

use App\Helper\Auth;
use App\Models\Gallery;
use App\Models\Photo;
use App\Models\ShareLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;

class SharedGalleryUploadController
{
    public function __invoke(ShareLink $shareLink, Request $request, Gallery $gallery): RedirectResponse
    {
        $request->validate([
            'uploads' => ['required',
                File::image()
                    ->min(1)
                    ->max(5120)
                    ->types(['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif'])],
        ]);

        $file = $request->file('uploads');

        if ($request->image('uploads') === null) {
            abort(500);
        }

        $fileForCover = $request->image('uploads')
            ->cover(600, 600);

        $uuid = Str::uuid();
        $uuidName = $uuid . '.' . $file->getClientOriginalExtension();
        $coverName = $uuid . '_cover.jpg';

        $path = $file->storeAs('Images', $uuidName);
        if ($path === false) {
            abort(500);
        }
        $coverPath = $fileForCover->toJpeg(85)->storeAs('Images', $coverName);
        if ($coverPath === false) {
            abort(500);
        }

        $fileSize = Number::filesize($file->getSize());

        $gallery = DB::table('galleries')
            ->where('id', $shareLink->gallery_id)
            ->firstOrFail();


        # $userID = Auth::getUser()->id;

        $photo = new Photo();

        $photo->user_id = null;
        $photo->gallery_id = $shareLink->gallery_id;
        $photo->uuid_name = $uuidName;
        $photo->original_name = $file->getClientOriginalName();
        $photo->cover_name = $coverName;
        $photo->mime_type = $file->getClientMimeType();
        $photo->file_size = $fileSize;
        $photo->path = $path;

        $photo->save();

        return back();
    }
}

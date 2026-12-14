<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Helper\Auth;
use App\Models\Gallery;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;

class GalleryUploadController
{
    public function __invoke(Gallery $gallery, Request $request): RedirectResponse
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

        $userID = Auth::getUser()->id;

        $photo = new Photo();

        $photo->user_id = $userID;
        $photo->gallery_id = $gallery->id;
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

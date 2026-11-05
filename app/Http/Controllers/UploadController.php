<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;

class UploadController
{
    public function __invoke(Request $request)
    {
        $request->validate([
            'uploads' => ['required',
                File::image()
                    ->min(1)
                    ->max('5mb')]
        ]);

        $file = $request->file('uploads');

        $uuidName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('Images', $uuidName);

        $owner = 'admin';

        $photo = new Photo();

        $photo->uuid_name = $uuidName;
        $photo->original_name = $file->getClientOriginalName();
        $photo->mime_type = $file->getClientMimeType();
        $photo->path = $path;
        $photo->user_id = $owner;

        $photo->save();
    }
}

<?php

namespace App\Http\Controllers;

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

        $file->storeAs('Images', $uuidName);

        DB::insert('insert into photos (uuid, original_name, mime_type, path) values (?, ?, ?, ?)', [
            $uuidName,
            $file->getClientOriginalName(),
            $file->getClientMimeType(),
            'storage/app/private/Images'
            ]);
    }
}

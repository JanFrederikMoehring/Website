<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController
{
    public function __invoke(Request $request)
    {
        foreach ($request->file('image_uploads') as $image) {
           Storage::disk('local')->putFile('Images', $image);
        }
    }
}

//$path = $image->store('Images', 'public');
//echo $path . '<br>';

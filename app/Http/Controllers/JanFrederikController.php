<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JanFrederikController
{
    public function __invoke(Request $request)
    {
        $name = $request->input('name');

        return view('jan-frederik', [
            'name' => $name,
        ]);
    }
}

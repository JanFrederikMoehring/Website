<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class JanFrederikController
{
    public function __invoke(Request $request): View
    {
        $name = $request->input('name');

        return view('jan-frederik', [
            'name' => $name,
        ]);
    }
}

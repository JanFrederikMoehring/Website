<?php

use App\Http\Controllers\ImageController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JanFrederikController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::get('/jan-frederik', JanFrederikController::class)
        ->name('jan-frederik');

    Route::get('/photos/{filename}', ImageController::class)
        ->name('photos');

    Route::post('/uploads', UploadController::class)
        ->name('uploads');

    Route::get('/', IndexController::class)
        ->name('index');
});

Route::get('/login', function() {
    return view('login');
})->name('login');

Route::post('/login', LoginController::class)
    ->name('login.attempt');

Route::post('logout', function() {
    Auth::guard('web')->logout();
    Session::invalidate();
    Session::regenerateToken();
    return redirect('/login');
})->name('logout');

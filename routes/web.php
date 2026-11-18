<?php

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GalleryOverviewController;
use App\Http\Controllers\GalleryUploadController;
use App\Http\Controllers\GenerateCoverController;
use App\Http\Controllers\MakeGalleryController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\PhotoOriginalController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JanFrederikController;
use App\Http\Controllers\ShareLinkController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::get('/jan-frederik', JanFrederikController::class)
        ->name('jan-frederik');

    Route::get('/photos/{filename}', PhotoController::class)
        ->name('photos');

    Route::get('/photos/original/{filename}', PhotoOriginalController::class)
        ->name('original.photos');

    Route::get('/', IndexController::class)
        ->name('index');

    Route::get('/gallery', GalleryOverviewController::class)
        ->name('gallery.overview');

    Route::get('/gallery/{gallery:gallery_slug}/cover', GenerateCoverController::class)
        ->name('gallery.cover');

    Route::get('/gallery/{gallery:gallery_slug}', GalleryController::class )
        ->can('view', 'gallery')
        ->name('gallery');

    Route::post('/gallery/{gallery:gallery_slug}/upload', GalleryUploadController::class )
        ->can('view', 'gallery')
        ->name('uploads');

    Route::post('/gallery', MakeGalleryController::class)
        ->name('make.gallery');
});

Route::get('/share-link/{shareLinkUuid}', ShareLinkController::class)
    ->name('share.link');

Route::view('/login', 'login')
    ->middleware('guest')
    ->name('login');

Route::post('/login', LoginController::class)
    ->name('login.attempt');

Route::post('logout', function() {
    Auth::guard('web')->logout();
    Session::invalidate();
    Session::regenerateToken();
    return redirect('/login');
})->name('logout');

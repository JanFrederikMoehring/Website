<?php

declare(strict_types=1);

use App\Http\Controllers\DeleteGalleryController;
use App\Http\Controllers\DeletePhotoController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GalleryOverviewController;
use App\Http\Controllers\GalleryUploadController;
use App\Http\Controllers\GenerateCoverController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JanFrederikController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LoginSubmitController;
use App\Http\Controllers\MakeGalleryController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\PhotoOriginalController;
use App\Http\Controllers\ShareLink\GenerateShareLink;
use App\Http\Controllers\ShareLink\ShareCoverOriginalController;
use App\Http\Controllers\ShareLink\SharedGalleryUploadController;
use App\Http\Controllers\ShareLink\ShareLinkController;
use App\Http\Controllers\ShareLink\SharePhotoOriginalController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/jan-frederik', JanFrederikController::class)
        ->name('jan-frederik');

    Route::get('/photos/{photo}', PhotoController::class)
        ->name('photos');

    Route::get('/photos/{photo:uuid_name}/delete', DeletePhotoController::class)
        ->name('delete.photos');

    Route::get('/photos/original/{photo}', PhotoOriginalController::class)
        ->name('original.photos');

    Route::get('/', IndexController::class)
        ->name('index');

    Route::get('/gallery/{gallery:gallery_slug}/generate-share-link', GenerateShareLink::class)
        ->name('generate.gallery.share.link');

    Route::get('/photos/{photo:uuid_name}/generate-share-link', GenerateShareLink::class)
        ->name('generate.photo.share.link');

    Route::get('/gallery', GalleryOverviewController::class)
        ->name('gallery.overview');

    Route::get('/gallery/{gallery:gallery_slug}/cover', GenerateCoverController::class)
        ->name('gallery.cover');

    Route::get('/gallery/{gallery:gallery_slug}', GalleryController::class)
        ->can('view', 'gallery')
        ->name('gallery');

    Route::get('/gallery/{gallery:gallery_slug}/delete', DeleteGalleryController::class)
        ->name('delete.gallery');

    Route::post('/gallery/{gallery:gallery_slug}/upload', GalleryUploadController::class)
        ->can('view', 'gallery')
        ->name('uploads');

    Route::post('/gallery', MakeGalleryController::class)
        ->name('make.gallery');
});

Route::post('/share-link/{shareLink:share_link_uuid}/shared-upload', SharedGalleryUploadController::class)
    ->name('shared.uploads');

Route::get('/share-link/{shareLink:share_link_uuid}', ShareLinkController::class)
    ->name('share.link');

Route::get('/share-link/{shareLink:share_link_uuid}/original/{photo:uuid_name}', SharePhotoOriginalController::class)
    ->name('shared.original.photos')
    ->withoutScopedBindings();

Route::get('/share-link/{shareLink:share_link_uuid}/cover/{photo:cover_name}', ShareCoverOriginalController::class)
    ->name('shared.original.covers')
    ->withoutScopedBindings();

Route::get('/login', LoginController::class)
    ->middleware('guest')
    ->name('login');

Route::post('/login', LoginSubmitController::class)
    ->name('login.attempt');

Route::post('logout', function () {
    Auth::guard('web')->logout();
    Session::invalidate();
    Session::regenerateToken();

    return back();
})->name('logout');

<?php

use App\Http\Controllers\ImageController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\JanFrederikController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', IndexController::class)
    ->name('index');

Route::get('/jan-frederik', JanFrederikController::class)
    ->name('jan-frederik');

Route::post('/uploads', UploadController::class)
    ->name('uploads');

Route::get('/photos/{filename}', ImageController::class)
    ->name('photos');

<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\JanFrederikController;
use \App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', IndexController::class)
    ->name('index');

Route::get('/jan-frederik', JanFrederikController::class)
    ->name('jan-frederik');

Route::post('/image_uploaded', ImageController::class)
    ->name('image.uploaded');

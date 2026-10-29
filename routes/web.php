<?php

use App\Http\Controllers\IndexController;
use App\Http\Controllers\JanFrederikController;
use Illuminate\Support\Facades\Route;

Route::get('/', IndexController::class)
    ->name('index');

Route::get('/jan-frederik', JanFrederikController::class)
    ->name('jan-frederik');

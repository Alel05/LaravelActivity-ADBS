<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use Illuminate\View\View;

Route::get('/', function (): View {
    return view('welcome');
});

Route::resource('posts', PostController::class);

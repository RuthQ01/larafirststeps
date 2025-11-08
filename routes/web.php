<?php

use App\Http\Controllers\PrimerControlador;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('test',[PrimerControlador::class,'index']);

Route::resource('posts', PostController::class);



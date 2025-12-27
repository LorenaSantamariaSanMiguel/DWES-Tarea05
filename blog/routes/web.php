<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController; //añadimos el controlador

Route::get('/', function () {
    return view('welcome');
});
//añadimos la ruta del controlador
Route::resource('posts', PostController::class);


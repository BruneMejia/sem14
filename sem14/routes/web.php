<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\contenedor1;

Route::get('/', function () {
    return view('welcome');
});

//           url pude ser cualquiera
Route::get('/pagina', [contenedor1::class, 'index']);
Route::get('/hambre', [contenedor1::class, 'hambre']);

<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| aqui se registran las rutas web las rutas son
| cargadas por el RouteServiceProvider y todas tendran el middleware web.
|
| las rutas API estan en routes/api.php
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/proveedores', function () {
    return view('proveedores');
});

<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web de tu aplicación. Estas rutas son
| cargadas por el RouteServiceProvider y todas tendrán el middleware "web".
|
| Las rutas API están en routes/api.php
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/proveedores', function () {
    return view('proveedores');
});

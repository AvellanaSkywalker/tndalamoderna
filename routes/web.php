<?php

use Illuminate\Support\Facades\Route;


Route::view('/', 'welcome');
Route::view('/{section}', 'welcome')->whereIn('section', [
    'caja', 'inventario', 'ventas', 'clientes', 'proveedores', 'lotes', 'alertas', 'reportes',
]);

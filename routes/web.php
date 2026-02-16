<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas de prueba para TestController
Route::prefix('api/test')->group(function () {
    // GET - Listar todos los recursos
    Route::get('/', [TestController::class, 'index']);
    
    // GET - Obtener un recurso específico
    Route::get('/{id}', [TestController::class, 'show']);
    
    // POST - Crear nuevo recurso
    Route::post('/', [TestController::class, 'store']);
    
    // PUT - Actualizar recurso
    Route::put('/{id}', [TestController::class, 'update']);
    
    // DELETE - Eliminar recurso
    Route::delete('/{id}', [TestController::class, 'destroy']);


});

Route::get('/', function () {
    return view('welcome');
});


// Rutas API para ProveedorController
Route::prefix('api/proveedores')->group(function () {
    // GET - Listar todos los proveedores (opcional: implementa index en el controlador)
    Route::get('/', [ProveedorController::class, 'index']);
    
    // GET - Mostrar un proveedor por id
    Route::get('/{id}', [ProveedorController::class, 'show']);
    
    // POST - Crear nuevo proveedor
    Route::post('/', [ProveedorController::class, 'store']);
    
    // PUT - Actualizar proveedor completo
    Route::put('/{id}', [ProveedorController::class, 'update']);
    
    // PATCH - Actualizar proveedor parcialmente (si lo deseas)
    Route::patch('/{id}', [ProveedorController::class, 'update']);
    
    // DELETE - Eliminar proveedor (si implementas destroy)
    Route::delete('/{id}', [ProveedorController::class, 'destroy']);
});

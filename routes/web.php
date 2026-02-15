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

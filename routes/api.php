<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AlertTrayController;
use App\Http\Controllers\BatchController;

/*
|--------------------------------------------------------------------------
| API routes
|--------------------------------------------------------------------------
|
| rutas API RESTful para consumo desde el frontend
|
| Convención:
| - GET     /recurso        → index()   - Listar todos
| - GET     /recurso/{id}   → show()    - Ver uno
| - POST    /recurso        → store()   - Crear
| - PUT     /recurso/{id}   → update()  - Actualizar
| - DELETE  /recurso/{id}   → destroy() - Eliminar
|
*/

// ============================================================================
//  VENTAS sales
// ============================================================================
Route::prefix('ventas')->name('sales.')->group(function () {
    // CRUD básico
    Route::get('/', [SaleController::class, 'index'])->name('index');              // Lista ventas
    Route::get('/{id}', [SaleController::class, 'show'])->name('show');            // Ve venta especifica
    Route::post('/', [SaleController::class, 'store'])->name('store');             // registra venta
    Route::put('/{id}', [SaleController::class, 'update'])->name('update');        // actualiza venta
    Route::delete('/{id}', [SaleController::class, 'destroy'])->name('destroy');   // anula venta

    // Reportes especiales
    Route::get('/reportes/corte-diario', [SaleController::class, 'corteDiario'])->name('corte-diario');
    Route::get('/reportes/semanal', [SaleController::class, 'reporteSemanal'])->name('reporte-semanal');
    Route::get('/reportes/hoy', [SaleController::class, 'ventasHoy'])->name('ventas-hoy');

    // PDF
    Route::get('/{id}/pdf', [SaleController::class, 'generatePDF'])->name('pdf');
});

// ============================================================================
//  PRODUCTOS Products
// ============================================================================
Route::prefix('productos')->name('products.')->group(function () {
    // CRUD básico
    Route::get('/', [ProductController::class, 'index'])->name('index');           // lista productos
    Route::get('/{id}', [ProductController::class, 'show'])->name('show');         // ve producto
    Route::post('/', [ProductController::class, 'store'])->name('store');          // crea producto
    Route::put('/{id}', [ProductController::class, 'update'])->name('update');     // actualiza producto
    Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy'); // elimina producto

    // Búsqueda y filtros
    Route::get('/buscar/{query}', [ProductController::class, 'search'])->name('search');
    Route::get('/categoria/{categoria}', [ProductController::class, 'byCategory'])->name('by-category');
    Route::get('/stock-bajo', [ProductController::class, 'lowStock'])->name('low-stock');

    // Stock
    Route::post('/{id}/ajustar-stock', [ProductController::class, 'adjustStock'])->name('adjust-stock');
});

// ============================================================================
//  CLIENTES customers
// ============================================================================
Route::prefix('clientes')->name('customers.')->group(function () {
    // CRUD básico
    Route::get('/', [CustomerController::class, 'index'])->name('index');          // lista clientes
    Route::get('/{id}', [CustomerController::class, 'show'])->name('show');        // ve cliente
    Route::post('/', [CustomerController::class, 'store'])->name('store');         // crea cliente
    Route::put('/{id}', [CustomerController::class, 'update'])->name('update');    // actualiza cliente
    Route::delete('/{id}', [CustomerController::class, 'destroy'])->name('destroy'); // elimina cliente

    // historial
    Route::get('/{id}/compras', [CustomerController::class, 'purchases'])->name('purchases');
});

// ============================================================================
//  PROVEEDORES suppliers
// ============================================================================
Route::prefix('proveedores')->name('suppliers.')->group(function () {
    // CRUD básico
    Route::get('/', [SupplierController::class, 'index'])->name('index');          // lista proveedores
    Route::get('/{id}', [SupplierController::class, 'show'])->name('show');        //ve proveedor
    Route::post('/', [SupplierController::class, 'store'])->name('store');         // xrea proveedor
    Route::put('/{id}', [SupplierController::class, 'update'])->name('update');    // actualiza proveedor
    Route::delete('/{id}', [SupplierController::class, 'destroy'])->name('destroy'); // elimina proveedor

    // productos del proveedor
    Route::get('/{id}/productos', [SupplierController::class, 'products'])->name('products');
});

// ============================================================================
//  ALERTAS DE CHAROLA (Alert Tray)
// ============================================================================
Route::prefix('alertas-charola')->name('alerts.')->group(function () {
    // CRUD básico
    Route::get('/', [AlertTrayController::class, 'index'])->name('index');         // lista alertas
    Route::get('/{id}', [AlertTrayController::class, 'show'])->name('show');       // ve alerta
    Route::post('/', [AlertTrayController::class, 'store'])->name('store');        // crea alerta
    Route::put('/{id}', [AlertTrayController::class, 'update'])->name('update');   // actualiza alerta
    Route::delete('/{id}', [AlertTrayController::class, 'destroy'])->name('destroy'); // limina alerta

    // alertas activas que requieren atencion
    Route::get('/activas/todas', [AlertTrayController::class, 'getActive'])->name('active');

    // marca como resuelta
    Route::patch('/{id}/resolver', [AlertTrayController::class, 'resolve'])->name('resolve');
});

// ============================================================================
//  LOTES batches
// ============================================================================
Route::prefix('lotes')->name('batches.')->group(function () {
    // CRUD básico
    Route::get('/', [BatchController::class, 'index'])->name('index');             // lista lotes
    Route::get('/{id}', [BatchController::class, 'show'])->name('show');           // ve lote
    Route::post('/', [BatchController::class, 'store'])->name('store');            // crea lote
    Route::put('/{id}', [BatchController::class, 'update'])->name('update');       // actualiza lote
    Route::delete('/{id}', [BatchController::class, 'destroy'])->name('destroy');  // wlimina lote

    // lotes por producto
    Route::get('/producto/{productoId}', [BatchController::class, 'byProduct'])->name('by-product');

    // lotes proximos a vencer
    Route::get('/proximos-vencer/{dias}', [BatchController::class, 'expiringInDays'])->name('expiring');
});

// ============================================================================
//  HEALTH CHECK
// ============================================================================
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toDateTimeString(),
        'mode' => config('app.sales_mode', 'sp'),
        'environment' => config('app.env'),
    ]);
})->name('health');

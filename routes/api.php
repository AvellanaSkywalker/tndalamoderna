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
| API Routes
|--------------------------------------------------------------------------
|
| Rutas API RESTful para consumo desde el frontend Vue.js
| Todas las rutas tienen prefijo '/api' automáticamente (ver bootstrap/app.php)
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
//  VENTAS (Sales)
// ============================================================================
Route::prefix('ventas')->name('sales.')->group(function () {
    // CRUD básico
    Route::get('/', [SaleController::class, 'index'])->name('index');              // Listar ventas
    Route::get('/{id}', [SaleController::class, 'show'])->name('show');            // Ver venta específica
    Route::post('/', [SaleController::class, 'store'])->name('store');             // Registrar venta
    Route::put('/{id}', [SaleController::class, 'update'])->name('update');        // Actualizar venta
    Route::delete('/{id}', [SaleController::class, 'destroy'])->name('destroy');   // Anular venta

    // Reportes especiales
    Route::get('/reportes/corte-diario', [SaleController::class, 'corteDiario'])->name('corte-diario');
    Route::get('/reportes/semanal', [SaleController::class, 'reporteSemanal'])->name('reporte-semanal');
    Route::get('/reportes/hoy', [SaleController::class, 'ventasHoy'])->name('ventas-hoy');

    // PDF
    Route::get('/{id}/pdf', [SaleController::class, 'generatePDF'])->name('pdf');
});

// ============================================================================
//  PRODUCTOS (Products)
// ============================================================================
Route::prefix('productos')->name('products.')->group(function () {
    // CRUD básico
    Route::get('/', [ProductController::class, 'index'])->name('index');           // Listar productos
    Route::get('/{id}', [ProductController::class, 'show'])->name('show');         // Ver producto
    Route::post('/', [ProductController::class, 'store'])->name('store');          // Crear producto
    Route::put('/{id}', [ProductController::class, 'update'])->name('update');     // Actualizar producto
    Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy'); // Eliminar producto

    // Búsqueda y filtros
    Route::get('/buscar/{query}', [ProductController::class, 'search'])->name('search');
    Route::get('/categoria/{categoria}', [ProductController::class, 'byCategory'])->name('by-category');
    Route::get('/stock-bajo', [ProductController::class, 'lowStock'])->name('low-stock');

    // Stock
    Route::post('/{id}/ajustar-stock', [ProductController::class, 'adjustStock'])->name('adjust-stock');
});

// ============================================================================
//  CLIENTES (Customers)
// ============================================================================
Route::prefix('clientes')->name('customers.')->group(function () {
    // CRUD básico
    Route::get('/', [CustomerController::class, 'index'])->name('index');          // Listar clientes
    Route::get('/{id}', [CustomerController::class, 'show'])->name('show');        // Ver cliente
    Route::post('/', [CustomerController::class, 'store'])->name('store');         // Crear cliente
    Route::put('/{id}', [CustomerController::class, 'update'])->name('update');    // Actualizar cliente
    Route::delete('/{id}', [CustomerController::class, 'destroy'])->name('destroy'); // Eliminar cliente

    // Historial
    Route::get('/{id}/compras', [CustomerController::class, 'purchases'])->name('purchases');
});

// ============================================================================
//  PROVEEDORES (Suppliers)
// ============================================================================
Route::prefix('proveedores')->name('suppliers.')->group(function () {
    // CRUD básico
    Route::get('/', [SupplierController::class, 'index'])->name('index');          // Listar proveedores
    Route::get('/{id}', [SupplierController::class, 'show'])->name('show');        // Ver proveedor
    Route::post('/', [SupplierController::class, 'store'])->name('store');         // Crear proveedor
    Route::put('/{id}', [SupplierController::class, 'update'])->name('update');    // Actualizar proveedor
    Route::delete('/{id}', [SupplierController::class, 'destroy'])->name('destroy'); // Eliminar proveedor

    // Productos del proveedor
    Route::get('/{id}/productos', [SupplierController::class, 'products'])->name('products');
});

// ============================================================================
//  ALERTAS DE CHAROLA (Alert Tray)
// ============================================================================
Route::prefix('alertas-charola')->name('alerts.')->group(function () {
    // CRUD básico
    Route::get('/', [AlertTrayController::class, 'index'])->name('index');         // Listar alertas
    Route::get('/{id}', [AlertTrayController::class, 'show'])->name('show');       // Ver alerta
    Route::post('/', [AlertTrayController::class, 'store'])->name('store');        // Crear alerta
    Route::put('/{id}', [AlertTrayController::class, 'update'])->name('update');   // Actualizar alerta
    Route::delete('/{id}', [AlertTrayController::class, 'destroy'])->name('destroy'); // Eliminar alerta

    // Alertas activas (que requieren atención)
    Route::get('/activas/todas', [AlertTrayController::class, 'getActive'])->name('active');

    // Marcar como resuelta
    Route::patch('/{id}/resolver', [AlertTrayController::class, 'resolve'])->name('resolve');
});

// ============================================================================
//  LOTES (Batches)
// ============================================================================
Route::prefix('lotes')->name('batches.')->group(function () {
    // CRUD básico
    Route::get('/', [BatchController::class, 'index'])->name('index');             // Listar lotes
    Route::get('/{id}', [BatchController::class, 'show'])->name('show');           // Ver lote
    Route::post('/', [BatchController::class, 'store'])->name('store');            // Crear lote
    Route::put('/{id}', [BatchController::class, 'update'])->name('update');       // Actualizar lote
    Route::delete('/{id}', [BatchController::class, 'destroy'])->name('destroy');  // Eliminar lote

    // Lotes por producto
    Route::get('/producto/{productoId}', [BatchController::class, 'byProduct'])->name('by-product');

    // Lotes próximos a vencer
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

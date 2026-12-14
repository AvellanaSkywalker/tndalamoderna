<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\AlertTrayController;
use App\Http\Controllers\BatchController;


Route::prefix('ventas')->whereNumber('id')->name('sales.')->group(function () {
    Route::get('/', [SaleController::class, 'index'])->name('index');
    Route::get('/{id}', [SaleController::class, 'show'])->name('show');
    Route::post('/', [SaleController::class, 'store'])->name('store');
    Route::put('/{id}', [SaleController::class, 'update'])->name('update');
    Route::delete('/{id}', [SaleController::class, 'destroy'])->name('destroy');

    Route::get('/reportes/corte-diario', [SaleController::class, 'corteDiario'])->name('corte-diario');
    Route::get('/reportes/semanal', [SaleController::class, 'reporteSemanal'])->name('reporte-semanal');
    Route::get('/reportes/hoy', [SaleController::class, 'ventasHoy'])->name('ventas-hoy');

    Route::get('/{id}/pdf', [SaleController::class, 'generatePDF'])->name('pdf');
});

Route::prefix('productos')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{id}', [ProductController::class, 'show'])->whereNumber('id')->name('show');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::put('/{id}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');

    Route::get('/buscar/{query}', [ProductController::class, 'search'])->name('search');
    Route::get('/categoria/{categoria}', [ProductController::class, 'byCategory'])->name('by-category');
    Route::get('/stock-bajo', [ProductController::class, 'lowStock'])->name('low-stock');

    Route::post('/{id}/ajustar-stock', [ProductController::class, 'adjustStock'])->name('adjust-stock');
});

Route::prefix('clientes')->name('customers.')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('index');
    Route::get('/{id}', [CustomerController::class, 'show'])->name('show');
    Route::post('/', [CustomerController::class, 'store'])->name('store');
    Route::put('/{id}', [CustomerController::class, 'update'])->name('update');
    Route::delete('/{id}', [CustomerController::class, 'destroy'])->name('destroy');

    Route::get('/{id}/compras', [CustomerController::class, 'purchases'])->name('purchases');
});

Route::prefix('proveedores')->name('suppliers.')->group(function () {
    Route::get('/', [SupplierController::class, 'index'])->name('index');
    Route::get('/{id}', [SupplierController::class, 'show'])->name('show');
    Route::post('/', [SupplierController::class, 'store'])->name('store');
    Route::put('/{id}', [SupplierController::class, 'update'])->name('update');
    Route::delete('/{id}', [SupplierController::class, 'destroy'])->name('destroy');

    Route::get('/{id}/productos', [SupplierController::class, 'products'])->name('products');
});

Route::prefix('alertas-charola')->name('alerts.')->group(function () {
    Route::get('/', [AlertTrayController::class, 'index'])->name('index');
    Route::get('/{id}', [AlertTrayController::class, 'show'])->name('show');
    Route::post('/', [AlertTrayController::class, 'store'])->name('store');
    Route::put('/{id}', [AlertTrayController::class, 'update'])->name('update');
    Route::delete('/{id}', [AlertTrayController::class, 'destroy'])->name('destroy');

    Route::get('/activas/todas', [AlertTrayController::class, 'getActive'])->name('active');

    Route::patch('/{id}/resolver', [AlertTrayController::class, 'resolve'])->name('resolve');
});

Route::prefix('lotes')->name('batches.')->group(function () {
    Route::get('/', [BatchController::class, 'index'])->name('index');
    Route::get('/{id}', [BatchController::class, 'show'])->name('show');
    Route::post('/', [BatchController::class, 'store'])->name('store');
    Route::put('/{id}', [BatchController::class, 'update'])->name('update');
    Route::delete('/{id}', [BatchController::class, 'destroy'])->name('destroy');

    Route::get('/producto/{productoId}', [BatchController::class, 'byProduct'])->name('by-product');

    Route::get('/proximos-vencer/{dias}', [BatchController::class, 'expiringInDays'])->name('expiring');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toDateTimeString(),
        'mode' => config('app.sales_mode', 'sp'),
        'environment' => config('app.env'),
    ]);
})->name('health');

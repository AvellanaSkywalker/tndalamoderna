<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Sale (Ventas)
use App\Contracts\SaleRepositoryInterface;
use App\Repositories\SaleRepository;

// Product (Productos)
use App\Contracts\ProductRepositoryInterface;
use App\Repositories\ProductRepository;

// Customer (Clientes)
use App\Contracts\CustomerRepositoryInterface;
use App\Repositories\CustomerRepository;

// Supplier (Proveedores)
use App\Contracts\SupplierRepositoryInterface;
use App\Repositories\SupplierRepository;

// Alert (Alertas)
use App\Contracts\AlertRepositoryInterface;
use App\Repositories\AlertRepository;

// Batch (Lotes)
use App\Contracts\BatchRepositoryInterface;
use App\Repositories\BatchRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Sale Repository
        $this->app->bind(
            SaleRepositoryInterface::class,
            SaleRepository::class
        );

        // Product Repository
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        // Customer Repository
        $this->app->bind(
            CustomerRepositoryInterface::class,
            CustomerRepository::class
        );

        // Supplier Repository
        $this->app->bind(
            SupplierRepositoryInterface::class,
            SupplierRepository::class
        );

        // Alert Repository
        $this->app->bind(
            AlertRepositoryInterface::class,
            AlertRepository::class
        );

        // Batch Repository
        $this->app->bind(
            BatchRepositoryInterface::class,
            BatchRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

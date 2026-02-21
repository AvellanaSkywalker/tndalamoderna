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
     */
    public function register(): void
    {
        $this->app->bind(
            SaleRepositoryInterface::class,
            SaleRepository::class
        );

        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

        $this->app->bind(
            CustomerRepositoryInterface::class,
            CustomerRepository::class
        );

        $this->app->bind(
            SupplierRepositoryInterface::class,
            SupplierRepository::class
        );

        $this->app->bind(
            AlertRepositoryInterface::class,
            AlertRepository::class
        );

        $this->app->bind(
            BatchRepositoryInterface::class,
            BatchRepository::class
        );
    }

    /**
     */
    public function boot(): void
    {
        //
    }
}

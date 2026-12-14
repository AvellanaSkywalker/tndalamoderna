<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Contracts\SaleRepositoryInterface;
use App\Repositories\SaleRepository;

use App\Contracts\ProductRepositoryInterface;
use App\Repositories\ProductRepository;

use App\Contracts\CustomerRepositoryInterface;
use App\Repositories\CustomerRepository;

use App\Contracts\SupplierRepositoryInterface;
use App\Repositories\SupplierRepository;

use App\Contracts\AlertRepositoryInterface;
use App\Repositories\AlertRepository;

use App\Contracts\BatchRepositoryInterface;
use App\Repositories\BatchRepository;

class RepositoryServiceProvider extends ServiceProvider
{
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

    public function boot(): void
    {
    }
}

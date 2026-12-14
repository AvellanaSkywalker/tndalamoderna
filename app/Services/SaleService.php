<?php

namespace App\Services;

use App\Contracts\SaleRepositoryInterface;
use App\DTOs\SaleData;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InsufficientPaymentException;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class SaleService
{
    private string $mode;

    public function __construct(
        private SaleRepositoryInterface $saleRepository
    ) {
        $this->mode = config('app.sales_mode', 'sp');
    }

    public function registerSale(SaleData $saleData): array
    {
        return $this->mode === 'eloquent'
            ? $this->registerSaleWithEloquent($saleData)
            : $this->registerSaleWithSP($saleData);
    }

    public function registerSaleWithSP(SaleData $saleData): array
    {
        return DB::transaction(function () use ($saleData) {
            $this->validateSaleData($saleData);
            return $this->saleRepository->registerSaleWithSP($saleData);
        });
    }

    public function registerSaleWithEloquent(SaleData $saleData): array
    {
        return DB::transaction(function () use ($saleData) {
            $this->validateSaleData($saleData);
            return $this->saleRepository->registerSaleWithEloquent($saleData);
        });
    }

    private function validateSaleData(SaleData $saleData): void
    {
        if ($saleData->payment < $saleData->total) {
            throw new InsufficientPaymentException(
                $saleData->total,
                $saleData->payment
            );
        }

        $quantities = [];
        foreach ($saleData->details as $detail) {
            $quantities[$detail->productId] = ($quantities[$detail->productId] ?? 0) + $detail->quantity;
        }

        $products = Product::whereKey(array_keys($quantities))
            ->orderBy('ID_Producto')->lockForUpdate()->get()->keyBy('ID_Producto');

        foreach ($quantities as $productId => $quantity) {
            $producto = $products->get($productId);

            if (!$producto) {
                throw new \Exception("Producto con ID {$productId} no encontrado");
            }

            if (!$producto->Producto_Activo) {
                throw new \Exception("El producto '{$producto->Nombre_Producto}' está inactivo");
            }

            if ($producto->Cantidad < $quantity) {
                throw new InsufficientStockException(
                    $producto->Nombre_Producto,
                    $producto->Cantidad,
                    $quantity
                );
            }
        }
    }

    public function getAllSales(): array
    {
        return $this->saleRepository->getAll();
    }

    public function getSaleById(int $saleId): ?array
    {
        return $this->saleRepository->getById($saleId);
    }

    public function getDailyCashCut(string $date): array
    {
        $cut = $this->mode === 'eloquent'
            ? $this->saleRepository->getDailyCashCutWithEloquent($date)
            : $this->saleRepository->getDailyCashCutWithSP($date);

        $refunds = Sale::whereDate('Fecha_Anulacion', $date)->sum('Total');
        $gross = $cut['efectivo_en_caja'] ?? Sale::whereDate('Fecha_y_Hora_Venta', $date)->sum('Total');
        $cut['total_anulado'] = round((float) $refunds, 2);
        $cut['efectivo_en_caja'] = round($gross - $refunds, 2);

        return $cut;
    }

    public function getWeeklyReport(string $startDate, string $endDate): array
    {
        if ($this->mode === 'eloquent') {
            return $this->saleRepository->getWeeklyReportWithEloquent($startDate, $endDate);
        }

        return $this->saleRepository->getWeeklyReportWithSP($startDate, $endDate);
    }

    public function setMode(string $mode): void
    {
        if (!in_array($mode, ['sp', 'eloquent'])) {
            throw new \InvalidArgumentException("Modo inválido: {$mode}");
        }

        $this->mode = $mode;
    }

    public function getMode(): string
    {
        return $this->mode;
    }
}

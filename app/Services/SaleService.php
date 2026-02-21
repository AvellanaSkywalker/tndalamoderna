<?php

namespace App\Services;

use App\Contracts\SaleRepositoryInterface;
use App\DTOs\SaleData;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InsufficientPaymentException;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SaleService
{
    /**
     * Configuración: Modo de operación
     * 
     * 'sp' = Usar stored procedures (por defecto)
     * 'eloquent' = Usar Eloquent (migrado)
     * 
     */
    private string $mode;

    public function __construct(
        private SaleRepositoryInterface $saleRepository
    ) {
        $this->mode = config('app.sales_mode', 'sp');
    }

    /**
     * registra nueva venta
     * 
     * Usa el modo configurado (SP o Eloquent)
     */
    public function registerSale(SaleData $saleData): array
    {
        // valida datos antes de procesar
        $this->validateSaleData($saleData);

        // ejecuta dentro de transaccion
        return DB::transaction(function () use ($saleData) {
            if ($this->mode === 'eloquent') {
                return $this->saleRepository->registerSaleWithEloquent($saleData);
            }

            // por defecto: usar SP 
            return $this->saleRepository->registerSaleWithSP($saleData);
        });
    }

    /**
     *  Forzar uso de SP
     *
     */
    public function registerSaleWithSP(SaleData $saleData): array
    {
        $this->validateSaleData($saleData);

        return DB::transaction(function () use ($saleData) {
            return $this->saleRepository->registerSaleWithSP($saleData);
        });
    }

    /**
     *  Forzar uso de Eloquent
     * 
     * Útil para testing de la migración
     */
    public function registerSaleWithEloquent(SaleData $saleData): array
    {
        $this->validateSaleData($saleData);

        return DB::transaction(function () use ($saleData) {
            return $this->saleRepository->registerSaleWithEloquent($saleData);
        });
    }

    /**
     * valida datos de la venta
     */
    private function validateSaleData(SaleData $saleData): void
    {
        // Validar pago suficiente
        if ($saleData->payment < $saleData->total) {
            throw new InsufficientPaymentException(
                $saleData->total,
                $saleData->payment
            );
        }

        //valida stock disponible para cada producto
        foreach ($saleData->details as $detail) {
            $producto = Product::find($detail->productId);

            if (!$producto) {
                throw new \Exception("Producto con ID {$detail->productId} no encontrado");
            }

            if (!$producto->Producto_Activo) {
                throw new \Exception("El producto '{$producto->Nombre_Producto}' está inactivo");
            }

            if ($producto->Cantidad < $detail->quantity) {
                throw new InsufficientStockException(
                    $producto->Nombre_Producto,
                    $producto->Cantidad,
                    $detail->quantity
                );
            }
        }
    }

    /**
     * obtiene  todas las ventas
     */
    public function getAllSales(): array
    {
        return $this->saleRepository->getAll();
    }

    /**
     * obtiene venta por ID
     */
    public function getSaleById(int $saleId): ?array
    {
        return $this->saleRepository->getById($saleId);
    }

    /**
     * obtiene corte diario
     */
    public function getDailyCashCut(string $date): array
    {
        if ($this->mode === 'eloquent') {
            return $this->saleRepository->getDailyCashCutWithEloquent($date);
        }

        return $this->saleRepository->getDailyCashCutWithSP($date);
    }

    /**
     * obtiene reporte semanal
     */
    public function getWeeklyReport(string $startDate, string $endDate): array
    {
        if ($this->mode === 'eloquent') {
            return $this->saleRepository->getWeeklyReportWithEloquent($startDate, $endDate);
        }

        return $this->saleRepository->getWeeklyReportWithSP($startDate, $endDate);
    }

    /**
     * cambia modo de operación dinámicamente (solo para testing)
     */
    public function setMode(string $mode): void
    {
        if (!in_array($mode, ['sp', 'eloquent'])) {
            throw new \InvalidArgumentException("Modo inválido: {$mode}");
        }

        $this->mode = $mode;
    }

    /**
     * obtiene modo actual
     */
    public function getMode(): string
    {
        return $this->mode;
    }
}

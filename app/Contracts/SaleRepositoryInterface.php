<?php

namespace App\Contracts;

use App\DTOs\SaleData;

interface SaleRepositoryInterface
{
    /**
     * registra venta usando stored procedure 
     */
    public function registerSaleWithSP(SaleData $saleData): array;

    /**
     * registra venta usando Eloquent 
     */
    public function registerSaleWithEloquent(SaleData $saleData): array;

    /**
     * obtiene todas las ventas
     */
    public function getAll(): array;

    /**
     * obtiene venta por ID
     */
    public function getById(int $saleId): ?array;

    /**
     * obtiene corte diario usando SP
     */
    public function getDailyCashCutWithSP(string $date): array;

    /**
     * obtiene corte diario usando Eloquent
     */
    public function getDailyCashCutWithEloquent(string $date): array;

    /**
     * obtiene reporte semanal usando SP
     */
    public function getWeeklyReportWithSP(string $startDate, string $endDate): array;

    /**
     * obtiene reporte semanal usando Eloquent
     */
    public function getWeeklyReportWithEloquent(string $startDate, string $endDate): array;
}

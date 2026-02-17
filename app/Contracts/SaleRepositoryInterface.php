<?php

namespace App\Contracts;

use App\DTOs\SaleData;

interface SaleRepositoryInterface
{
    /**
     * Registrar venta usando stored procedure (método original)
     */
    public function registerSaleWithSP(SaleData $saleData): array;

    /**
     * Registrar venta usando Eloquent (método migrado)
     */
    public function registerSaleWithEloquent(SaleData $saleData): array;

    /**
     * Obtener todas las ventas
     */
    public function getAll(): array;

    /**
     * Obtener venta por ID
     */
    public function getById(int $saleId): ?array;

    /**
     * Obtener corte diario usando SP
     */
    public function getDailyCashCutWithSP(string $date): array;

    /**
     * Obtener corte diario usando Eloquent
     */
    public function getDailyCashCutWithEloquent(string $date): array;

    /**
     * Obtener reporte semanal usando SP
     */
    public function getWeeklyReportWithSP(string $startDate, string $endDate): array;

    /**
     * Obtener reporte semanal usando Eloquent
     */
    public function getWeeklyReportWithEloquent(string $startDate, string $endDate): array;
}

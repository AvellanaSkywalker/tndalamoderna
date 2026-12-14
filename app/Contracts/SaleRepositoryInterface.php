<?php

namespace App\Contracts;

use App\DTOs\SaleData;

interface SaleRepositoryInterface
{
    public function registerSaleWithSP(SaleData $saleData): array;

    public function registerSaleWithEloquent(SaleData $saleData): array;

    public function getAll(): array;

    public function getById(int $saleId): ?array;

    public function getDailyCashCutWithSP(string $date): array;

    public function getDailyCashCutWithEloquent(string $date): array;

    public function getWeeklyReportWithSP(string $startDate, string $endDate): array;

    public function getWeeklyReportWithEloquent(string $startDate, string $endDate): array;
}

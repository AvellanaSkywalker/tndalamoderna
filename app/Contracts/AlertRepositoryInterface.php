<?php

namespace App\Contracts;

interface AlertRepositoryInterface
{
    public function generateAlertsWithSP(): bool;

    public function generateAlertsWithEloquent(): bool;

    public function getAllAlerts(): array;

    public function getAlertsByType(string $tipo): array;

    public function getTodayAlerts(): array;

    public function getActiveAlerts(): array;

    public function createAlert(array $data);

    public function resolveAlert(int $id): bool;

    public function deleteAlert(int $id): bool;
}

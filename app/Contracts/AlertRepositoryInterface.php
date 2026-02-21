<?php

namespace App\Contracts;

interface AlertRepositoryInterface
{
    /**
     * genera alertas automaticas (SP)
     */
    public function generateAlertsWithSP(): bool;

    /**
     * genera alertas automaticas (Eloquent)
     */
    public function generateAlertsWithEloquent(): bool;

    /**
     * obtiene todas las alertas
     */
    public function getAllAlerts(): array;

    /**
     * obtiene alertas por tipo
     */
    public function getAlertsByType(string $tipo): array;

    /**
     * obtiene alertas del dia
     */
    public function getTodayAlerts(): array;

    /**
     * obtiene alertas activas (no resueltas)
     */
    public function getActiveAlerts(): array;

    /**
     * crea una alerta manualmente
     */
    public function createAlert(array $data);

    /**
     * marca alerta como resuelta
     */
    public function resolveAlert(int $id): bool;

    /**
     * elimina una alerta
     */
    public function deleteAlert(int $id): bool;
}

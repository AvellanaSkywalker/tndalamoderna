<?php

namespace App\Contracts;

interface AlertRepositoryInterface
{
    /**
     * Generar alertas automáticas (SP)
     */
    public function generateAlertsWithSP(): bool;

    /**
     * Generar alertas automáticas (Eloquent)
     */
    public function generateAlertsWithEloquent(): bool;

    /**
     * Obtener todas las alertas
     */
    public function getAllAlerts(): array;

    /**
     * Obtener alertas por tipo
     */
    public function getAlertsByType(string $tipo): array;

    /**
     * Obtener alertas del día
     */
    public function getTodayAlerts(): array;

    /**
     * Obtener alertas activas (no resueltas)
     */
    public function getActiveAlerts(): array;

    /**
     * Crear una alerta manualmente
     */
    public function createAlert(array $data);

    /**
     * Marcar alerta como resuelta
     */
    public function resolveAlert(int $id): bool;

    /**
     * Eliminar una alerta
     */
    public function deleteAlert(int $id): bool;
}

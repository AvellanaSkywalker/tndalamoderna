<?php

namespace App\Services;

use App\Contracts\AlertRepositoryInterface;

class AlertService
{
    public function __construct(
        private AlertRepositoryInterface $alertRepository
    ) {}

    /**
     * Generar alertas automáticas
     */
    public function generateAlerts(): bool
    {
        $mode = config('app.sales_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->alertRepository->generateAlertsWithEloquent();
        }

        return $this->alertRepository->generateAlertsWithSP();
    }

    /**
     * Obtener todas las alertas
     */
    public function getAllAlerts(): array
    {
        return $this->alertRepository->getAllAlerts();
    }

    /**
     * Obtener alertas por tipo
     */
    public function getAlertsByType(string $tipo): array
    {
        $tiposValidos = ['stock_bajo', 'proximo_caducar', 'vencido'];

        if (!in_array($tipo, $tiposValidos)) {
            throw new \InvalidArgumentException(
                'Tipo de alerta inválido. Tipos válidos: ' . implode(', ', $tiposValidos)
            );
        }

        return $this->alertRepository->getAlertsByType($tipo);
    }

    /**
     * Obtener alertas del día
     */
    public function getTodayAlerts(): array
    {
        $alerts = $this->alertRepository->getTodayAlerts();

        // Agrupar por tipo para resumen
        $summary = [];
        foreach ($alerts as $alert) {
            $tipo = $alert['Tipo_Alerta'] ?? 'sin_tipo';
            $summary[$tipo] = ($summary[$tipo] ?? 0) + 1;
        }

        return [
            'alerts' => $alerts,
            'total' => count($alerts),
            'summary' => $summary
        ];
    }

    /**
     * Obtener alertas activas (no resueltas)
     */
    public function getActiveAlerts(): array
    {
        return $this->alertRepository->getActiveAlerts();
    }

    /**
     * Crear alerta manualmente
     */
    public function createAlert(array $data)
    {
        $this->validateAlertData($data);
        return $this->alertRepository->createAlert($data);
    }

    /**
     * Marcar alerta como resuelta
     */
    public function resolveAlert(int $id): bool
    {
        return $this->alertRepository->resolveAlert($id);
    }

    /**
     * Eliminar una alerta
     */
    public function deleteAlert(int $id): bool
    {
        return $this->alertRepository->deleteAlert($id);
    }

    /**
     * Validar datos de alerta
     */
    private function validateAlertData(array $data): void
    {
        $tiposValidos = ['stock_bajo', 'proximo_caducar', 'vencido'];

        if (isset($data['Tipo_Alerta']) && !in_array($data['Tipo_Alerta'], $tiposValidos)) {
            throw new \InvalidArgumentException(
                'Tipo de alerta inválido. Tipos válidos: ' . implode(', ', $tiposValidos)
            );
        }

        if (!isset($data['id_producto'])) {
            throw new \InvalidArgumentException('El id_producto es requerido');
        }
    }
}

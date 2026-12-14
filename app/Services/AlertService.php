<?php

namespace App\Services;

use App\Contracts\AlertRepositoryInterface;

class AlertService
{
    public function __construct(
        private AlertRepositoryInterface $alertRepository
    ) {}

    public function generateAlerts(): bool
    {
        $mode = config('app.sales_mode', 'sp');

        if ($mode === 'eloquent') {
            return $this->alertRepository->generateAlertsWithEloquent();
        }

        return $this->alertRepository->generateAlertsWithSP();
    }

    public function getAllAlerts(): array
    {
        return $this->alertRepository->getAllAlerts();
    }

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

    public function getTodayAlerts(): array
    {
        $alerts = $this->alertRepository->getTodayAlerts();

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

    public function getActiveAlerts(): array
    {
        return $this->alertRepository->getActiveAlerts();
    }

    public function createAlert(array $data)
    {
        $this->validateAlertData($data);
        return $this->alertRepository->createAlert($data);
    }

    public function resolveAlert(int $id): bool
    {
        return $this->alertRepository->resolveAlert($id);
    }

    public function deleteAlert(int $id): bool
    {
        return $this->alertRepository->deleteAlert($id);
    }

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

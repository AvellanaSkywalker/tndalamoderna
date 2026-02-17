<?php

namespace App\Services;

use App\Contracts\BatchRepositoryInterface;

class BatchService
{
    public function __construct(
        private BatchRepositoryInterface $batchRepository
    ) {}

    /**
     * Obtener todos los lotes
     */
    public function getAllBatches(): array
    {
        return $this->batchRepository->getAllBatches();
    }

    /**
     * Obtener un lote por ID
     */
    public function getBatchById(int $id)
    {
        return $this->batchRepository->getBatchById($id);
    }

    /**
     * Crear un nuevo lote
     */
    public function createBatch(array $data)
    {
        $this->validateBatchData($data);
        return $this->batchRepository->createBatch($data);
    }

    /**
     * Actualizar un lote
     */
    public function updateBatch(int $id, array $data): bool
    {
        return $this->batchRepository->updateBatch($id, $data);
    }

    /**
     * Eliminar un lote
     */
    public function deleteBatch(int $id): bool
    {
        return $this->batchRepository->deleteBatch($id);
    }

    /**
     * Obtener lotes por producto
     */
    public function getBatchesByProduct(int $productId): array
    {
        return $this->batchRepository->getBatchesByProduct($productId);
    }

    /**
     * Obtener lotes próximos a vencer
     */
    public function getExpiringBatches(int $days): array
    {
        if ($days < 1 || $days > 365) {
            throw new \InvalidArgumentException(
                'El número de días debe estar entre 1 y 365'
            );
        }

        return $this->batchRepository->getExpiringBatches($days);
    }

    /**
     * Obtener lotes vencidos
     */
    public function getExpiredBatches(): array
    {
        return $this->batchRepository->getExpiredBatches();
    }

    /**
     * Validar datos del lote
     */
    private function validateBatchData(array $data): void
    {
        if (isset($data['Fecha_Caducidad'])) {
            $caducidad = new \DateTime($data['Fecha_Caducidad']);
            if ($caducidad <= new \DateTime()) {
                throw new \InvalidArgumentException(
                    'La fecha de caducidad debe ser futura'
                );
            }
        }

        if (isset($data['Num_Lote']) && empty(trim($data['Num_Lote']))) {
            throw new \InvalidArgumentException(
                'El número de lote no puede estar vacío'
            );
        }
    }
}

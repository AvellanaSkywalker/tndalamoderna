<?php

namespace App\Services;

use App\Contracts\BatchRepositoryInterface;

class BatchService
{
    public function __construct(
        private BatchRepositoryInterface $batchRepository
    ) {}

    public function getAllBatches(): array
    {
        return $this->batchRepository->getAllBatches();
    }

    public function getBatchById(int $id)
    {
        return $this->batchRepository->getBatchById($id);
    }

    public function createBatch(array $data)
    {
        $this->validateBatchData($data);
        return $this->batchRepository->createBatch($data);
    }

    public function updateBatch(int $id, array $data): bool
    {
        return $this->batchRepository->updateBatch($id, $data);
    }

    public function deleteBatch(int $id): bool
    {
        return $this->batchRepository->deleteBatch($id);
    }

    public function getBatchesByProduct(int $productId): array
    {
        return $this->batchRepository->getBatchesByProduct($productId);
    }

    public function getExpiringBatches(int $days): array
    {
        if ($days < 1 || $days > 365) {
            throw new \InvalidArgumentException(
                'El número de días debe estar entre 1 y 365'
            );
        }

        return $this->batchRepository->getExpiringBatches($days);
    }

    public function getExpiredBatches(): array
    {
        return $this->batchRepository->getExpiredBatches();
    }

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

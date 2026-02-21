<?php

namespace App\Contracts;

interface BatchRepositoryInterface
{
    /**
     * obtiene todos los lotes
     */
    public function getAllBatches(): array;

    /**
     * obtiene un lote por ID
     */
    public function getBatchById(int $id);

    /**
     * crea un nuevo lote
     */
    public function createBatch(array $data);

    /**
     * actualiza un lote existente
     */
    public function updateBatch(int $id, array $data): bool;

    /**
     * elimina un lote
     */
    public function deleteBatch(int $id): bool;

    /**
     * obtiene lotes por producto
     */
    public function getBatchesByProduct(int $productId): array;

    /**
     * obtiene lotes próximos a vencer
     */
    public function getExpiringBatches(int $days): array;

    /**
     * obtiene lotes vencidos
     */
    public function getExpiredBatches(): array;
}

<?php

namespace App\Contracts;

interface BatchRepositoryInterface
{
    /**
     * Obtener todos los lotes
     */
    public function getAllBatches(): array;

    /**
     * Obtener un lote por ID
     */
    public function getBatchById(int $id);

    /**
     * Crear un nuevo lote
     */
    public function createBatch(array $data);

    /**
     * Actualizar un lote existente
     */
    public function updateBatch(int $id, array $data): bool;

    /**
     * Eliminar un lote
     */
    public function deleteBatch(int $id): bool;

    /**
     * Obtener lotes por producto
     */
    public function getBatchesByProduct(int $productId): array;

    /**
     * Obtener lotes próximos a vencer
     */
    public function getExpiringBatches(int $days): array;

    /**
     * Obtener lotes vencidos
     */
    public function getExpiredBatches(): array;
}

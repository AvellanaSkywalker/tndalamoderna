<?php

namespace App\Contracts;

interface BatchRepositoryInterface
{
    public function getAllBatches(): array;

    public function getBatchById(int $id);

    public function createBatch(array $data);

    public function updateBatch(int $id, array $data): bool;

    public function deleteBatch(int $id): bool;

    public function getBatchesByProduct(int $productId): array;

    public function getExpiringBatches(int $days): array;

    public function getExpiredBatches(): array;
}

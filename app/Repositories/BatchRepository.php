<?php

namespace App\Repositories;

use App\Contracts\BatchRepositoryInterface;
use App\Models\Batch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BatchRepository implements BatchRepositoryInterface
{
    public function getAllBatches(): array
    {
        try {
            return Batch::orderBy('Fecha_Caducidad')->get()->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener lotes', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getBatchById(int $id)
    {
        try {
            return Batch::findOrFail($id);
        } catch (\Exception $e) {
            Log::error('Error al obtener lote', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function createBatch(array $data)
    {
        try {
            return Batch::create($data);
        } catch (\Exception $e) {
            Log::error('Error al crear lote', ['data' => $data, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function updateBatch(int $id, array $data): bool
    {
        try {
            $batch = Batch::findOrFail($id);
            $batch->update($data);
            return true;
        } catch (\Exception $e) {
            Log::error('Error al actualizar lote', [
                'id' => $id,
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function deleteBatch(int $id): bool
    {
        try {
            $batch = Batch::findOrFail($id);
            $batch->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error al eliminar lote', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getBatchesByProduct(int $productId): array
    {
        try {
            $batches = DB::select(
                "SELECT * FROM Lotes WHERE id_producto = ? ORDER BY Fecha_Caducidad",
                [$productId]
            );

            return $batches;
        } catch (\Exception $e) {
            Log::error('Error al obtener lotes por producto', [
                'product_id' => $productId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getExpiringBatches(int $days): array
    {
        try {
            $endDate = Carbon::now()->addDays($days);

            return Batch::whereBetween('Fecha_Caducidad', [now(), $endDate])
                ->orderBy('Fecha_Caducidad')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener lotes próximos a vencer', [
                'days' => $days,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getExpiredBatches(): array
    {
        try {
            return Batch::where('Fecha_Caducidad', '<', now())
                ->orderBy('Fecha_Caducidad', 'desc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener lotes vencidos', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}

<?php

namespace App\Repositories;

use App\Contracts\AlertRepositoryInterface;
use App\Models\AlertTray;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AlertRepository implements AlertRepositoryInterface
{
    public function generateAlertsWithSP(): bool
    {
        try {
            DB::statement('EXEC sp_generar_alertas');
            return true;
        } catch (\Exception $e) {
            Log::error('Error al generar alertas con SP', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function generateAlertsWithEloquent(): bool
    {
        try {
            DB::beginTransaction();

            // Limpiar alertas anteriores del día
            AlertTray::whereDate('Fecha_Generada', today())->delete();

            // Generar alertas de stock bajo
            $productosStockBajo = Product::whereRaw('Cantidad <= stock_minimo')->get();

            foreach ($productosStockBajo as $producto) {
                AlertTray::create([
                    'id_producto' => $producto->id,
                    'Tipo_Alerta' => 'stock_bajo',
                    'Cantidad' => $producto->stock,
                    'Fecha_Generada' => now()
                ]);
            }

            // Generar alertas de productos próximos a caducar (15 días)
            $lotes = DB::table('Lotes')
                ->whereBetween('Fecha_Caducidad', [today(), today()->addDays(15)])
                ->get();

            foreach ($lotes as $lote) {
                AlertTray::create([
                    'id_producto' => $lote->id_producto ?? null,
                    'Tipo_Alerta' => 'proximo_caducar',
                    'Cantidad' => $lote->cantidad ?? 0,
                    'Fecha_Generada' => now()
                ]);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al generar alertas con Eloquent', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getAllAlerts(): array
    {
        try {
            return AlertTray::orderBy('Fecha_Generada', 'desc')->get()->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener todas las alertas', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getAlertsByType(string $tipo): array
    {
        try {
            return AlertTray::where('Tipo_Alerta', $tipo)
                ->orderBy('Fecha_Generada', 'desc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener alertas por tipo', [
                'tipo' => $tipo,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getTodayAlerts(): array
    {
        try {
            return AlertTray::whereDate('Fecha_Generada', today())
                ->orderBy('Fecha_Generada', 'desc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener alertas del día', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function getActiveAlerts(): array
    {
        try {
            return AlertTray::where('Resuelta', false)
                ->orWhereNull('Resuelta')
                ->orderBy('Fecha_Generada', 'desc')
                ->get()
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error al obtener alertas activas', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function createAlert(array $data)
    {
        try {
            return AlertTray::create($data);
        } catch (\Exception $e) {
            Log::error('Error al crear alerta', ['data' => $data, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function resolveAlert(int $id): bool
    {
        try {
            $alert = AlertTray::findOrFail($id);
            $alert->update(['Resuelta' => true]);
            return true;
        } catch (\Exception $e) {
            Log::error('Error al resolver alerta', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    public function deleteAlert(int $id): bool
    {
        try {
            $alert = AlertTray::findOrFail($id);
            $alert->delete();
            return true;
        } catch (\Exception $e) {
            Log::error('Error al eliminar alerta', ['id' => $id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}

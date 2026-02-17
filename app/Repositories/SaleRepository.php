<?php

namespace App\Repositories;

use App\Contracts\SaleRepositoryInterface;
use App\DTOs\SaleData;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class SaleRepository implements SaleRepositoryInterface
{
    /**
     * MÉTODO PRINCIPAL: Registrar venta usando Stored Procedure
     * 
     * Este es el método que se usa actualmente en producción.
     * Mantiene la lógica en la base de datos.
     */
    public function registerSaleWithSP(SaleData $saleData): array
    {
        // Preparar datos para el SP
        $detallesJson = json_encode(array_map(function ($detail) {
            return [
                'ID_Producto' => $detail->productId,
                'Cantidad' => $detail->quantity,
                'Precio_Unitario' => $detail->unitPrice,
                'Subtotal' => $detail->subtotal,
                'Descuento' => $detail->discount
            ];
        }, $saleData->details));

        // Llamar al stored procedure
        $result = DB::select(
            'EXEC sp_registrar_venta ?, ?, ?, ?, ?',
            [
                $saleData->customerId,
                $saleData->total,
                $saleData->payment,
                $saleData->change,
                $detallesJson
            ]
        );

        return [
            'sale_id' => $result[0]->ID_Venta ?? null,
            'message' => $result[0]->Mensaje ?? 'Venta registrada correctamente',
            'total' => $saleData->total,
            'change' => $saleData->change
        ];
    }

    /**
     * MÉTODO ALTERNATIVO: Registrar venta usando Eloquent
     * 
     * Este método replica la lógica del SP pero usando Eloquent.
     * Útil para migración futura o cuando se necesite mayor control.
     * 
     * NOTA: No se usa por defecto, solo como alternativa de migración.
     */
    public function registerSaleWithEloquent(SaleData $saleData): array
    {
        // Crear la venta
        $venta = Sale::create([
            'ID_Cliente' => $saleData->customerId,
            'Total' => $saleData->total,
            'Pago' => $saleData->payment,
            'Cambio' => $saleData->change,
            'Fecha_y_Hora_Venta' => now()
        ]);

        // Crear los detalles y actualizar inventario
        foreach ($saleData->details as $detail) {
            // Crear detalle de venta
            SaleDetail::create([
                'ID_Venta' => $venta->ID_Venta,
                'ID_Producto' => $detail->productId,
                'Cantidad' => $detail->quantity,
                'Precio_Unitario' => $detail->unitPrice,
                'Subtotal' => $detail->subtotal,
                'Descuento' => $detail->discount
            ]);

            // Actualizar inventario (restar stock)
            $producto = Product::find($detail->productId);
            if ($producto) {
                $producto->Cantidad -= $detail->quantity;
                $producto->save();
            }
        }

        return [
            'sale_id' => $venta->ID_Venta,
            'message' => 'Venta registrada correctamente (Eloquent)',
            'total' => $saleData->total,
            'change' => $saleData->change
        ];
    }

    /**
     * Obtener todas las ventas con sus relaciones
     */
    public function getAll(): array
    {
        return Sale::with(['customer', 'details.product'])
            ->orderBy('Fecha_y_Hora_Venta', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Obtener venta por ID con relaciones
     */
    public function getById(int $saleId): ?array
    {
        $venta = Sale::with(['customer', 'details.product'])
            ->find($saleId);

        return $venta ? $venta->toArray() : null;
    }

    /**
     * MÉTODO PRINCIPAL: Corte diario usando Stored Procedure
     */
    public function getDailyCashCutWithSP(string $date): array
    {
        $result = DB::select('EXEC sp_corte_diario ?', [$date]);

        return !empty($result) ? (array) $result[0] : [];
    }

    /**
     * MÉTODO ALTERNATIVO: Corte diario usando Eloquent
     */
    public function getDailyCashCutWithEloquent(string $date): array
    {
        $ventas = Sale::whereDate('Fecha_y_Hora_Venta', $date)->get();

        $totalVentas = $ventas->count();
        $montoTotal = $ventas->sum('Total');
        $totalPagado = $ventas->sum('Pago');
        $totalCambio = $ventas->sum('Cambio');

        return [
            'fecha' => $date,
            'total_ventas' => $totalVentas,
            'monto_total' => $montoTotal,
            'total_pagado' => $totalPagado,
            'total_cambio' => $totalCambio,
            'efectivo_en_caja' => $montoTotal
        ];
    }

    /**
     * MÉTODO PRINCIPAL: Reporte semanal usando Stored Procedure
     */
    public function getWeeklyReportWithSP(string $startDate, string $endDate): array
    {
        $result = DB::select('EXEC sp_reporte_semanal ?, ?', [$startDate, $endDate]);

        return array_map(fn($row) => (array) $row, $result);
    }

    /**
     * MÉTODO ALTERNATIVO: Reporte semanal usando Eloquent
     */
    public function getWeeklyReportWithEloquent(string $startDate, string $endDate): array
    {
        $ventas = Sale::with(['details.product'])
            ->whereBetween('Fecha_y_Hora_Venta', [$startDate, $endDate])
            ->get();

        $totalVentas = $ventas->count();
        $montoTotal = $ventas->sum('Total');

        // Productos más vendidos
        $productosVendidos = [];
        foreach ($ventas as $venta) {
            foreach ($venta->detalles as $detalle) {
                $productoId = $detalle->ID_Producto;
                if (!isset($productosVendidos[$productoId])) {
                    $productosVendidos[$productoId] = [
                        'producto' => $detalle->producto->Nombre_Producto ?? 'Desconocido',
                        'cantidad_vendida' => 0,
                        'ingresos' => 0
                    ];
                }
                $productosVendidos[$productoId]['cantidad_vendida'] += $detalle->Cantidad;
                $productosVendidos[$productoId]['ingresos'] += $detalle->Subtotal;
            }
        }

        return [
            'periodo' => [
                'inicio' => $startDate,
                'fin' => $endDate
            ],
            'resumen' => [
                'total_ventas' => $totalVentas,
                'monto_total' => $montoTotal
            ],
            'productos_vendidos' => array_values($productosVendidos)
        ];
    }
}

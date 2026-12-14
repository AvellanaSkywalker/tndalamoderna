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
    public function registerSaleWithSP(SaleData $saleData): array
    {
        $detallesJson = json_encode(array_map(function ($detail) {
            return [
                'ID_Producto' => $detail->productId,
                'Cantidad' => $detail->quantity,
                'Precio_Unitario' => $detail->unitPrice,
                'Subtotal' => $detail->subtotal,
                'Descuento' => $detail->discount
            ];
        }, $saleData->details));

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

    public function registerSaleWithEloquent(SaleData $saleData): array
    {
        $venta = Sale::create([
            'ID_Cliente' => $saleData->customerId,
            'Total' => $saleData->total,
            'Pago' => $saleData->payment,
            'Cambio' => $saleData->change,
            'Fecha_y_Hora_Venta' => now()
        ]);

        foreach ($saleData->details as $detail) {
            SaleDetail::create([
                'ID_Venta' => $venta->ID_Venta,
                'ID_Producto' => $detail->productId,
                'Cantidad' => $detail->quantity,
                'Precio_Unitario' => $detail->unitPrice,
                'Subtotal' => $detail->subtotal,
                'Descuento' => $detail->discount
            ]);

            Product::whereKey($detail->productId)->decrement('Cantidad', $detail->quantity);
        }

        return [
            'sale_id' => $venta->ID_Venta,
            'message' => 'Venta registrada correctamente (Eloquent)',
            'total' => $saleData->total,
            'change' => $saleData->change
        ];
    }

    public function getAll(): array
    {
        return Sale::with(['customer', 'details.product'])
            ->orderBy('Fecha_y_Hora_Venta', 'desc')
            ->get()
            ->toArray();
    }

    public function getById(int $saleId): ?array
    {
        $venta = Sale::with(['customer', 'details.product'])
            ->find($saleId);

        return $venta ? $venta->toArray() : null;
    }

    public function getDailyCashCutWithSP(string $date): array
    {
        $result = DB::select('EXEC sp_corte_diario ?', [$date]);

        return !empty($result) ? (array) $result[0] : [];
    }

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

    public function getWeeklyReportWithSP(string $startDate, string $endDate): array
    {
        $result = DB::select('EXEC sp_reporte_semanal ?, ?', [$startDate, $endDate]);

        return array_map(fn($row) => (array) $row, $result);
    }

    public function getWeeklyReportWithEloquent(string $startDate, string $endDate): array
    {
        $ventas = Sale::with(['details.product'])
            ->where('Fecha_y_Hora_Venta', '>=', $startDate)
            ->where('Fecha_y_Hora_Venta', '<', \Illuminate\Support\Carbon::parse($endDate)->addDay()->startOfDay())
            ->get();

        $totalVentas = $ventas->count();
        $montoTotal = $ventas->sum('Total');

        $productosVendidos = [];
        foreach ($ventas as $venta) {
            foreach ($venta->details as $detalle) {
                $productoId = $detalle->ID_Producto;
                if (!isset($productosVendidos[$productoId])) {
                    $productosVendidos[$productoId] = [
                        'producto' => $detalle->product->Nombre_Producto ?? 'Desconocido',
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

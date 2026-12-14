<?php

namespace App\Http\Controllers;

use App\Services\SaleService;
use App\Http\Requests\RegisterSaleRequest;
use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function __construct(
        private SaleService $saleService
    ) {}

    public function store(RegisterSaleRequest $request): JsonResponse
    {
        try {
            $result = $this->saleService->registerSale($request->toDTO());

            return response()->json([
                'message' => 'Venta registrada correctamente.',
                'data' => $result
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function index(): JsonResponse
    {
        try {
            $ventas = $this->saleService->getAllSales();
            return response()->json($ventas, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener las ventas.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $venta = $this->saleService->getSaleById($id);

            if (!$venta) {
                return response()->json(['message' => 'Venta no encontrada.'], 404);
            }

            return response()->json($venta, 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener la venta.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'ID_Cliente' => 'required|integer|exists:Clientes_Cat,ID_Cliente',
        ]);
        if ($request->except('ID_Cliente') !== []) {
            return response()->json(['message' => 'Solo se puede corregir el cliente de una venta registrada.'], 422);
        }

        return DB::transaction(function () use ($id, $data) {
            $sale = Sale::lockForUpdate()->findOrFail($id);
            if ($sale->Fecha_Anulacion !== null) {
                return response()->json(['message' => 'La venta ya fue anulada.'], 409);
            }
            $sale->update($data);

            return response()->json(['data' => $sale]);
        });
    }

    public function destroy(int $id): JsonResponse
    {
        return DB::transaction(function () use ($id) {
            $sale = Sale::lockForUpdate()->findOrFail($id);
            if ($sale->Fecha_Anulacion === null) {
                $items = $sale->details()->select('ID_Producto')
                    ->selectRaw('SUM(Cantidad) AS unidades')
                    ->groupBy('ID_Producto')->orderBy('ID_Producto')->get();
                foreach ($items as $item) {
                    $updated = Product::whereKey($item->ID_Producto)->increment('Cantidad', $item->unidades);
                    abort_unless($updated === 1, 409, 'No se pudo devolver un producto al inventario.');
                }
                $sale->Fecha_Anulacion = now();
                $sale->save();
            }

            return response()->json(['message' => 'Venta anulada.', 'data' => $sale]);
        }, 3);
    }

    public function ventasHoy(): JsonResponse
    {
        $start = today();
        $sales = Sale::with(['customer', 'details.product'])
            ->where('Fecha_y_Hora_Venta', '>=', $start)
            ->where('Fecha_y_Hora_Venta', '<', $start->copy()->addDay())
            ->orderByDesc('Fecha_y_Hora_Venta')->orderByDesc('ID_Venta')->get();

        return response()->json($sales);
    }

    public function generatePDF(int $id)
    {
        $sale = Sale::with('details.product')->findOrFail($id);

        return Pdf::loadView('ventas.comprobante', ['sale' => $sale])
            ->download("venta-{$id}.pdf");
    }

    public function corteDiario(Request $request): JsonResponse
    {
        try {
            $fecha = $request->input('fecha', now()->toDateString());
            $resultado = $this->saleService->getDailyCashCut($fecha);

            return response()->json([
                'message' => 'Corte diario generado correctamente.',
                'data' => $resultado
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al generar el corte diario.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function reporteSemanal(Request $request): JsonResponse
    {
        try {
            $fechaInicio = $request->input('fecha_inicio', now()->subDays(7)->toDateString());
            $fechaFin = $request->input('fecha_fin', now()->toDateString());

            $resultado = $this->saleService->getWeeklyReport($fechaInicio, $fechaFin);

            return response()->json([
                'message' => 'Reporte semanal generado correctamente.',
                'data' => $resultado
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al generar el reporte semanal.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function reporteSemanalPDF()
    {
        try {
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare('EXEC sp_reporte_semanal');
            $stmt->execute();

            $ventasDiarias = $stmt->fetchAll(\PDO::FETCH_OBJ);
            $stmt->nextRowset();
            $productos = $stmt->fetchAll(\PDO::FETCH_OBJ);
            $stmt->nextRowset();
            $gananciaSemanal = $stmt->fetchAll(\PDO::FETCH_OBJ);

            $alertasResumen = DB::table('Bandeja_Alertas')
                ->select('Tipo_Alerta', DB::raw('count(*) as total'))
                ->whereDate('Fecha_Generada', '>=', Carbon::now()->subDays(7))
                ->groupBy('Tipo_Alerta')
                ->pluck('total', 'Tipo_Alerta')
                ->toArray();

            $data = [
                'ventasDiarias' => $ventasDiarias,
                'productos' => $productos,
                'gananciaSemanal' => $gananciaSemanal[0] ?? (object)['ganancia_semanal' => 0],
                'alertasResumen' => $alertasResumen,
                'fechaInicio' => Carbon::now()->subDays(7)->format('d/m/Y'),
                'fechaFin' => Carbon::now()->format('d/m/Y'),
                'fechaReporte' => Carbon::now()->format('d/m/Y H:i:s')
            ];

            $pdf = Pdf::loadView('reportes.reporte_semanal', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('defaultFont', 'Arial');

            $nombreArchivo = 'reporte_semanal_' . Carbon::now()->format('Y-m-d_His') . '.pdf';

            return $pdf->download($nombreArchivo);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al generar el PDF.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

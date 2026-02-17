<?php

namespace App\Http\Controllers;

use App\Services\SaleService;
use App\Http\Requests\RegisterSaleRequest;
use App\Http\Resources\SaleResource;
use App\Http\Resources\SaleCollection;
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

    /**
     * Registrar una nueva venta
     * Usa el Service que delega al Repository (SP o Eloquent según config)
     */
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

    /**
     * Obtener todas las ventas
     */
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

    /**
     * Obtener una venta específica
     */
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

    /**
     * Corte de caja diario
     * Usa el Service que delega al Repository (SP o Eloquent según config)
     */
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

    /**
     * Reporte semanal
     * Usa el Service que delega al Repository (SP o Eloquent según config)
     */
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

    /**
     * Descargar reporte semanal en PDF
     */
    public function reporteSemanalPDF()
    {
        try {
            // Obtener datos del reporte
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare('EXEC sp_reporte_semanal');
            $stmt->execute();

            $ventasDiarias = $stmt->fetchAll(\PDO::FETCH_OBJ);
            $stmt->nextRowset();
            $productos = $stmt->fetchAll(\PDO::FETCH_OBJ);
            $stmt->nextRowset();
            $gananciaSemanal = $stmt->fetchAll(\PDO::FETCH_OBJ);

            // Obtener alertas recientes para incluir en el reporte
            $alertasResumen = DB::table('Bandeja_Alertas')
                ->select('Tipo_Alerta', DB::raw('count(*) as total'))
                ->whereDate('Fecha_Generada', '>=', Carbon::now()->subDays(7))
                ->groupBy('Tipo_Alerta')
                ->pluck('total', 'Tipo_Alerta')
                ->toArray();

            // Preparar datos para la vista
            $data = [
                'ventasDiarias' => $ventasDiarias,
                'productos' => $productos,
                'gananciaSemanal' => $gananciaSemanal[0] ?? (object)['ganancia_semanal' => 0],
                'alertasResumen' => $alertasResumen,
                'fechaInicio' => Carbon::now()->subDays(7)->format('d/m/Y'),
                'fechaFin' => Carbon::now()->format('d/m/Y'),
                'fechaReporte' => Carbon::now()->format('d/m/Y H:i:s')
            ];

            // Generar PDF
            $pdf = Pdf::loadView('reportes.reporte_semanal', $data)
                ->setPaper('a4', 'portrait')
                ->setOption('defaultFont', 'Arial');

            // Descargar PDF con nombre descriptivo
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

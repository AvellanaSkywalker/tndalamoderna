<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Http\Requests\CreateProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\AdjustStockRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService
    ) {}

    /**
     * GET /api/productos
     * Listar todos los productos
     */
    public function index(): JsonResponse
    {
        try {
            $products = $this->productService->getProducts();

            return response()->json([
                'data' => $products
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener productos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/productos/{id}
     * Ver un producto específico
     */
    public function show(int $id): JsonResponse
    {
        try {
            $product = $this->productService->getProducts($id);

            if (empty($product)) {
                return response()->json([
                    'message' => 'Producto no encontrado'
                ], 404);
            }

            return response()->json([
                'data' => $product[0]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/productos
     * Crear nuevo producto
     */
    public function store(CreateProductRequest $request): JsonResponse
    {
        try {
            $product = $this->productService->createProduct($request->validated());

            return response()->json([
                'message' => 'Producto creado correctamente',
                'data' => $product
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * PUT /api/productos/{id}
     * Actualizar producto
     */
    public function update(UpdateProductRequest $request, int $id): JsonResponse
    {
        try {
            $this->productService->updateProduct($id, $request->validated());

            return response()->json([
                'message' => 'Producto actualizado correctamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * DELETE /api/productos/{id}
     * Eliminar producto
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->productService->deleteProduct($id);

            return response()->json([
                'message' => 'Producto eliminado correctamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/productos/buscar/{query}
     * Buscar productos
     */
    public function search(string $query): JsonResponse
    {
        try {
            $products = $this->productService->searchProducts($query);

            return response()->json([
                'data' => $products
            ], 200);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error en la búsqueda',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/productos/categoria/{categoria}
     * Productos por categoría
     */
    public function byCategory(string $categoria): JsonResponse
    {
        try {
            $products = $this->productService->getProductsByCategory($categoria);

            return response()->json([
                'data' => $products
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al filtrar por categoría',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * GET /api/productos/stock-bajo
     * Productos con stock bajo
     */
    public function lowStock(): JsonResponse
    {
        try {
            $products = $this->productService->getLowStockProducts();

            return response()->json([
                'data' => $products,
                'count' => count($products)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener productos con stock bajo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /api/productos/{id}/ajustar-stock
     * Ajustar stock de un producto
     */
    public function adjustStock(AdjustStockRequest $request, int $id): JsonResponse
    {
        try {
            $this->productService->adjustStock(
                $id,
                $request->validated()['cantidad'],
                $request->validated()['motivo']
            );

            return response()->json([
                'message' => 'Stock ajustado correctamente'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al ajustar stock',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

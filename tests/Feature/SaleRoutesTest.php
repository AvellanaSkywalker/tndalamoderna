<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SaleRoutesTest extends TestCase
{
    public function test_sale_correction_receipt_and_refund_on_the_following_day(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:', 'app.sales_mode' => 'eloquent']);
        DB::statement('CREATE TABLE Ventas (ID_Venta INTEGER PRIMARY KEY, ID_Cliente INTEGER, Fecha_y_Hora_Venta DATETIME, Total NUMERIC, Pago NUMERIC, Cambio NUMERIC)');
        DB::statement('CREATE TABLE Clientes_Cat (ID_Cliente INTEGER PRIMARY KEY)');
        DB::statement('CREATE TABLE Productos_Cat (ID_Producto INTEGER PRIMARY KEY, Nombre_Producto TEXT, Cantidad INTEGER)');
        DB::statement('CREATE TABLE Detalle_Venta (ID_Detalle_Venta INTEGER PRIMARY KEY, ID_Venta INTEGER, ID_Producto INTEGER, Cantidad INTEGER, Precio_Unitario NUMERIC, Subtotal NUMERIC)');
        (require database_path('migrations/2026_12_13_000001_add_fecha_anulacion_to_ventas.php'))->up();

        $this->travelTo(now()->startOfDay()->setTime(12, 0));
        $saleDate = today()->toDateString();
        DB::table('Clientes_Cat')->insert([['ID_Cliente' => 1], ['ID_Cliente' => 2]]);
        DB::table('Productos_Cat')->insert(['ID_Producto' => 1, 'Nombre_Producto' => 'Arroz', 'Cantidad' => 3]);
        DB::table('Ventas')->insert(['ID_Venta' => 1, 'ID_Cliente' => 1, 'Fecha_y_Hora_Venta' => now(), 'Total' => 20, 'Pago' => 50, 'Cambio' => 30]);
        DB::table('Detalle_Venta')->insert(['ID_Venta' => 1, 'ID_Producto' => 1, 'Cantidad' => 2, 'Precio_Unitario' => 10, 'Subtotal' => 20]);

        $this->getJson('/api/ventas/reportes/hoy')->assertOk()->assertJsonPath('0.ID_Venta', 1);
        $this->putJson('/api/ventas/1', ['ID_Cliente' => 2])->assertOk()->assertJsonPath('data.ID_Cliente', 2);
        $this->putJson('/api/ventas/1', ['ID_Cliente' => 2, 'Total' => 0])->assertUnprocessable();
        $this->travel(1)->days();
        $this->getJson('/api/ventas/reportes/hoy')->assertExactJson([]);
        $this->deleteJson('/api/ventas/1')->assertOk();
        $this->deleteJson('/api/ventas/1')->assertOk();
        $this->assertDatabaseHas('Productos_Cat', ['ID_Producto' => 1, 'Cantidad' => 5]);
        $this->getJson("/api/ventas/reportes/corte-diario?fecha={$saleDate}")->assertOk()->assertJsonPath('data.efectivo_en_caja', 20);
        $this->getJson('/api/ventas/reportes/corte-diario')->assertOk()->assertJsonPath('data.efectivo_en_caja', -20);
        $this->putJson('/api/ventas/1', ['ID_Cliente' => 1])->assertConflict();
        $receipt = $this->get('/api/ventas/1/pdf')->assertOk()->assertDownload('venta-1.pdf');
        $this->assertStringStartsWith('%PDF-', $receipt->getContent());
        $this->deleteJson('/api/ventas/99')->assertNotFound();
    }
}

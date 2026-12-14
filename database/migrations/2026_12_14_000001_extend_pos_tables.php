<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('Detalle_Venta', function (Blueprint $table) {
            $table->decimal('Subtotal', 18, 2)->nullable();
            $table->decimal('Descuento', 18, 2)->default(0);
        });
        Schema::table('Productos_Cat', function (Blueprint $table) {
            $table->integer('stock_minimo')->default(5);
            $table->string('categoria', 50)->default('general');
        });
        Schema::table('Bandeja_Alertas', function (Blueprint $table) {
            $table->boolean('Resuelta')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('Detalle_Venta', fn (Blueprint $table) => $table->dropColumn('Subtotal', 'Descuento'));
        Schema::table('Productos_Cat', fn (Blueprint $table) => $table->dropColumn('stock_minimo', 'categoria'));
        Schema::table('Bandeja_Alertas', fn (Blueprint $table) => $table->dropColumn('Resuelta'));
    }
};

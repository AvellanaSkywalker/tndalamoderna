<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('Ventas', function (Blueprint $table) {
            $table->dateTime('Fecha_Anulacion')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('Ventas', function (Blueprint $table) {
            $table->dropIndex(['Fecha_Anulacion']);
            $table->dropColumn('Fecha_Anulacion');
        });
    }
};

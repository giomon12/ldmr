<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        Schema::table('orden_compra_detalles', function (Blueprint $table) {
            $table->foreignId('id_unidad_medida')
                ->constrained('unidad_medida')
                ->onDelete('restrict')
                ->onUpdate('cascade')
                ->after('descripcion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('orden_compra_detalles', function (Blueprint $table) {
            $table->dropForeign(['id_unidad_medida']);
            $table->dropColumn('id_unidad_medida');
        });
    }
};

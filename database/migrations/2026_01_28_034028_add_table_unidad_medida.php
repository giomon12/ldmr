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
        Schema::create('unidad_medida', function (Blueprint $table) {
            //
            $table->id();
            $table->string('nombre_unidad');
            $table->string('abreviacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('unidad_medida', function (Blueprint $table) {
            //
            $table->dropIfExists('unidad_medida');
        });
    }
};

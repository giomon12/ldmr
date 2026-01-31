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
        Schema:: create('proyectos', function (Blueprint $table) {
            //
            $table->id();
            $table->string('nombre');
            //EMNUM
            $table->enum('tipo', ['interno', 'externo']);
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->decimal('presupuesto', 15, 2);
            $table->text('descripcion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proyectos', function (Blueprint $table) {
            //
        });
    }
};

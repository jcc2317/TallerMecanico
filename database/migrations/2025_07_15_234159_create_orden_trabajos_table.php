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
        Schema::create('orden_trabajos', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('vehiculo_id');

            // Campos requeridos
            $table->timestamp('fecha_hora');
            $table->enum('estado', ['pendiente', 'en proceso', 'finalizada'])->default('pendiente');
            $table->decimal('total', 10, 2)->default(0);

            // Claves foráneas
            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('cascade');
            $table->foreign('vehiculo_id')->references('id')->on('vehiculos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_trabajos');
    }
};

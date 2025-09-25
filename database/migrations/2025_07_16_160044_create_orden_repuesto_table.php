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
        Schema::create('orden_repuesto', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('orden_trabajo_id');
        $table->unsignedBigInteger('repuesto_id');
        $table->integer('cantidad');

        // Claves foráneas
        $table->foreign('orden_trabajo_id')->references('id')->on('orden_trabajos')->onDelete('cascade');
        $table->foreign('repuesto_id')->references('id')->on('repuestos')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_repuesto');
    }
};

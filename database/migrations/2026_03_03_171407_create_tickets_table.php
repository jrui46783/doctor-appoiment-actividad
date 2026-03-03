<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de tickets de soporte.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // Usuario que creó el ticket
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Título del problema reportado
            $table->string('title');
            // Descripción detallada del problema
            $table->text('description');
            // Estado del ticket: abierto, en progreso, cerrado
            $table->enum('status', ['abierto', 'en_progreso', 'cerrado'])->default('abierto');
            $table->timestamps();
        });
    }

    /**
     * Eliminar la tabla de tickets.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

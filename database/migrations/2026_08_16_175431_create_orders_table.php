<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relación con el usuario que hizo el pedido.
            // constrained() asume tabla 'users' y columna 'id'.
            // cascadeOnDelete(): si se borra el usuario, se borran sus pedidos también.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->decimal('total', 8, 2); // Monto total del pedido
            $table->string('tracking_number')->unique(); // Número de seguimiento
            $table->string('status')->default('pendiente'); // pendiente, enviado, entregado, etc.

            $table->timestamps(); // created_at sirve como "fecha de compra"
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
<?php

use Carbon\Carbon;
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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users');
            $table->foreignId('id_direccion')->constrained('direccions');
            $table->date('fecha_pedido')->default(Carbon::now()->addMonth(3));
            $table->decimal('subtotal',20,2);
            $table->decimal('costo_envio',20,2);
            $table->decimal('costo_total',20,2);
            $table->enum('estado',['pendiente','en_preparacion','enviado','entregado','cancelado'])->default('pendiente');
            $table->enum('metodo_pago',['tarjeta','transferencia','paypal','contra_reembolso'])->default('tarjeta');
            $table->date('fecha_entrega_estimada')->default(Carbon::now()->addMonth(3));
            $table->date('fecha_entrega_real')->default(Carbon::now()->addMonth(3));
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};

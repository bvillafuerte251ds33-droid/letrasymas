<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cliente_id')
                ->constrained('clientes')
                ->restrictOnDelete();

            $table->timestamp('fecha_pedido')->useCurrent();

            $table->decimal('total', 10, 2)->default(0);

            $table->enum('estado', [
                'pendiente',
                'pagado',
                'preparando',
                'enviado',
                'entregado',
                'cancelado'
            ])->default('pendiente');

            $table->string('metodo_pago')->nullable();
            $table->string('direccion_entrega');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};

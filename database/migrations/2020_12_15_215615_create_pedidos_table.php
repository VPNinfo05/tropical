<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained();
            $table->foreignId('endereco_id')->constrained();
            $table->datetime('data_pedido');
            $table->datetime('data_prev_entrega');
            $table->datetime('data_finalizado');
            $table->string('observacoes')->nullable();
            $table->decimal('subtotal', 8,2);
            $table->decimal('desconto', 8,2);
            $table->decimal('frete', 8,2);
            $table->decimal('total', 8,2);
            $table->string('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedidos');
    }
}

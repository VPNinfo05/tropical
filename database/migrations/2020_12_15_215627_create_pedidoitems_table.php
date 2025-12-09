<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidoitemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedidoitems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained();
            $table->foreignId('produto_id')->constrained();
            $table->foreignId('item_id')->nullable()->constrained();
            $table->decimal('quantidade', 8,2);
            $table->decimal('preco_unitario', 8,2);
            $table->decimal('subtotal', 8,2);
            $table->decimal('desconto', 8,2);
            $table->decimal('total', 8,2);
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
        Schema::dropIfExists('pedidoitems');
    }
}

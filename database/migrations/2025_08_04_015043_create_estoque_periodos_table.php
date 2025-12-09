<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstoquePeriodosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('estoque_periodos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estoque_esteira_id')->constrained();
            $table->foreignId('produto_id')->constrained();
            $table->foreignId('item_id')->constrained();
            $table->string('hostname');
            $table->string('nome')->nullable();
            $table->text('local')->nullable();
            $table->dateTime('inicio');
            $table->dateTime('fim')->nullable();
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
        Schema::dropIfExists('estoque_periodos');
    }
}

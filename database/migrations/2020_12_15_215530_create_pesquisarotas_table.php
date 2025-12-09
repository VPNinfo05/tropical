<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePesquisarotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pesquisarotas', function (Blueprint $table) {
            $table->id();
            $table->string('cep_origem');
            $table->string('cep_destino');
            $table->decimal('distancia_metros', 8,2);
            $table->decimal('distancia_km', 8,2);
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
        Schema::dropIfExists('pesquisarotas');
    }
}

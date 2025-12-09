<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValorminimorotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('valorminimorotas', function (Blueprint $table) {
            $table->id();
            $table->decimal('km_inicio', 8,2);
            $table->decimal('km_final', 8,2);
            $table->decimal('valor_minimo', 8,2);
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
        Schema::dropIfExists('valorminimorotas');
    }
}

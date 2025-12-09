<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFotoToUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if ( Schema::hasColumn('users', 'perfil_foto_nome') == false ) {
                    $table->string('perfil_foto_nome')->nullable();
                }

                if ( Schema::hasColumn('users', 'perfil_foto_diretorio') == false ) {
                    $table->string('perfil_foto_diretorio')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
}

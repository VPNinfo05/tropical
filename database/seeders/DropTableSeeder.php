<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DropTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /**
         * Sequência do Array é importante para não dar conflito com as FK do banco
         */
        $old_database = [ 'trop_tb_rotas_valor',
            'trop_tb_rotas_pesquisa',
            'trop_tb_rotas_origem',
            'trop_tb_pedido_item',
            'trop_tb_pedido',
            'trop_tb_produto_vs_sabor',
            'trop_tb_produto',
            'trop_tb_elemento',
            'trop_tb_cliente',
            'trop_tb_user'
        ];

        foreach ($old_database as $table)
            if ( Schema::hasTable($table) )
                Schema::dropIfExists($table);
        
    }
}
    
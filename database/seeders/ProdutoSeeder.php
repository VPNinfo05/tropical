<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use DB;
use App\Models\Produto;
use Illuminate\Support\Str;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {        
        if ( Schema::hasTable('trop_tb_produto') )
            foreach( DB::select("select * from trop_tb_produto") as $item )
                Produto::firstOrCreate(['nome' => Str::title(Str::lower($item->PRODUTO))],[
                    'categoria_id' => null,
                    'descricao' => null,
                    'status' => 1,
                    'preco' => $item->VALOR,
                    'e_destaque' => 0,
                ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use DB;
use App\Models\Item;
use App\Models\Produto;
use App\Models\Elemento;
use App\Models\Tipoelemento;
use Exception;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if ( Schema::hasTable('trop_tb_produto') )
            if ( Schema::hasTable('trop_tb_produto_vs_sabor') )
                foreach( DB::select("select * from trop_tb_produto_vs_sabor") as $item )
                    $this->import( $item );
    }

    private function import($item)
    {
        try{
            
            /**
            * Mapeamento feito no banco com a query [select status, count(*) as qtde from trop_tb_produto_vs_sabor group by status ]
            */
            $status_ativo_old = 'Ativo';

            $trop_tb_produtos = DB::select("select * from trop_tb_produto where id = ? ", [ $item->ID_PRODUTO ]); 
            
            /**
             *  Produto ID não encontrado no banco antigo, então encerrar
             */
            if( count($trop_tb_produtos) == 0 ) return; 

            $trop_produto = $trop_tb_produtos[0];

            DB::beginTransaction();
            
            $produto = Produto::firstOrCreate(['nome' => Str::title(Str::lower( $trop_produto->PRODUTO ))],[
                'categoria_id' => null,
                'descricao' => null,
                'status' => 1,
                'preco' => $trop_produto->VALOR,
                'e_destaque' => 0,
            ]);

            $tipoelemento = Tipoelemento::firstOrCreate(['nome'=> 'Sabores']);
            
            $elemento = Elemento::firstOrCreate(['nome' => Str::title(Str::lower( $item->SABOR ))],[
                'tipoelemento_id' => $tipoelemento->id,
                'descricao' => null,
                'status' => 1  
            ]);
             
            Item::firstOrCreate([ 'elemento_id' => $elemento->id, 'produto_id' => $produto->id],[
                'adicional' => 0,
                'status' => ($item->STATUS == $status_ativo_old)? 1 : 0,
            ]);

           
            DB::commit();

        }catch(Exception $e){

            DB::rollback();
            throw $e;
        }
        
    }

}
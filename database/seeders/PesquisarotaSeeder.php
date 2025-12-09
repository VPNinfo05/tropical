<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesquisarota;
use Illuminate\Support\Facades\Schema;
use DB;

class PesquisarotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if ( Schema::hasTable('trop_tb_rotas_pesquisa') )
            foreach( DB::select("select * from trop_tb_rotas_pesquisa") as $item )
                Pesquisarota::firstOrCreate(['cep_origem' => $item->ORIGEM, 'cep_destino' => $item->DESTINO],[
                    'distancia_metros' => $item->DISTANCIA_METROS,
                    'distancia_km' => $item->DISTANCIA_KM
                ]);
    }
}

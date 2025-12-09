<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use DB;
use App\Models\Loja;
use App\Services\GoogleApi;

class LojaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if ( Schema::hasTable('trop_tb_rotas_origem') )
            foreach( DB::select("select * from trop_tb_rotas_origem") as $item )
                $this->create($item->NOME, $item->CEP);
        
        if( Loja::all()->count() > 0 ){
            if( Loja::where('e_saida_entrega', true)->count() == 0 ){
                $loja = Loja::first();
                $loja->e_saida_entrega = true;
                $loja->save();
            }
        }
            
    }

    private function create($nome_loja, $cep_loja)
    {
        // Loja já foi criada
        if( Loja::whereNome($nome_loja)->count() > 0 ) return;

        $loja = Loja::factory()->create(['nome'=> $nome_loja, 'cep' => $cep_loja, "logradouro" => "Tv. Ernestina", "bairro" => "Centro", "cidade" => "Nova Iguaçu", "uf" => "RJ", 'horario_inicio' => '08:00:00', 'horario_final' => '17:00:00']);

        try {
            $api = new GoogleApi;
            $resultado = $api->consultar_correios_cep($cep_loja, $cep_loja);
            $loja->cep = $resultado["cep"];
            $loja->logradouro = $resultado["logradouro"];
            $loja->bairro = $resultado["bairro"];
            $loja->cidade = $resultado["localidade"];
            $loja->uf = $resultado["uf"];
            $loja->save();

        } catch (Exception $e) {
            // do nothing    
        }

    }
}

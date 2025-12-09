<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use DB;
use App\Models\Elemento;
use App\Models\Tipoelemento;
use Illuminate\Support\Str;

class ElementoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        $tipoelemento = Tipoelemento::firstOrCreate(['nome'=> 'Sabores']);

        if ( Schema::hasTable('trop_tb_elemento') )
            foreach( DB::select("select * from trop_tb_elemento") as $item )
                Elemento::firstOrCreate(['nome' => Str::title(Str::lower( $item->NOME ))],[
                    'tipoelemento_id' => $tipoelemento->id,
                    'descricao' => null,
                    'status' => $item->STATUS == 'Ativo' ? 1 : 0  
                ]);
    }
}

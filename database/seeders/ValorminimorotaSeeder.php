<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Valorminimorota;
use Illuminate\Support\Facades\Schema;
use DB;

class ValorminimorotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if ( Schema::hasTable('trop_tb_rotas_valor') )
            foreach( DB::select("select * from trop_tb_rotas_valor") as $item )
                Valorminimorota::firstOrCreate(['km_inicio' => $item->KM_START, 'km_final' => $item->KM_END],[
                    'valor_minimo' => $item->VALOR_MINIMO
                ]);
    }
}

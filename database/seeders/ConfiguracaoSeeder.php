<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Configuracao;

class ConfiguracaoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $configuracoes = [
            [   'where' => ['nome' => 'percentual_grupo_deposito', 'tipo' => 'percentual'], 
                'fields_add_create' => [ 'valor' => 0.20]
            ],
            [   'where' => ['nome' => 'frete', 'tipo' => 'numerico'],
                'fields_add_create' => ['valor' => 2.0]
            ]
        ];

        /**
         * FirstOrCreate
         * @source: https://laravel.com/docs/8.x/eloquent#retrieving-or-creating-models
         */
        foreach($configuracoes as $conf )
            Configuracao::firstOrCreate($conf['where'], $conf['fields_add_create']);
    }
}

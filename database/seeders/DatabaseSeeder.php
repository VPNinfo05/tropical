<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (App::environment('production')){
            $this->call([
                CategoriaSeeder::class,
                TipoelementoSeeder::class,
                TipopagamentoSeeder::class,
                ConfiguracaoSeeder::class,
                LojaSeeder::class,
                FuncionarioSeeder::class,
                ElementoSeeder::class,
                ProdutoSeeder::class,
                ItemSeeder::class,
                PesquisarotaSeeder::class,
                ValorminimorotaSeeder::class,
                DropTableSeeder::class
            ]);
            /**ClienteSeeder::class,*/
        }
        if (App::environment('local')){
            $this->call([
                CategoriaSeeder::class,
                TipoelementoSeeder::class,
                TipopagamentoSeeder::class,
                ValorminimorotaSeeder::class,
                ConfiguracaoSeeder::class,
                \Database\Seeders\Dev\ProdutoSeeder::class,
                \Database\Seeders\Dev\ElementoSeeder::class,
                \Database\Seeders\Dev\ItemSeeder::class,
                \Database\Seeders\Dev\UserSeeder::class,
                \Database\Seeders\Dev\EnderecoSeeder::class,
                \Database\Seeders\Dev\ClienteSeeder::class,
                \Database\Seeders\Dev\LojaSeeder::class,
                \Database\Seeders\Dev\FuncionarioSeeder::class
            ]);
            //\Database\Seeders\Dev\ImagemSeeder::class,
        }


    }
}

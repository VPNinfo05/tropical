<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use App\Models\Produto;

class ProdutoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if( Produto::count() == 0 )
            Produto::factory()->times(10)->create();
    }
}

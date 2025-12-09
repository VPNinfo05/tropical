<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use App\Models\Loja;

class LojaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Loja::factory()->create([
            'cep' => '26030490',
            'e_saida_entrega' => true
        ]);
        Loja::factory()->create([
            'cep' => '20020021',
            'e_saida_entrega' => false
        ]);
    }
}

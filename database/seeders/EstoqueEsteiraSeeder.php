<?php

namespace Database\Seeders;

use App\Models\EstoqueEsteira;
use Illuminate\Database\Seeder;

class EstoqueEsteiraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tipos = [
            ['where' => ['hostname' => 'MC_FABRICA_0001'] , 'fields_add_create' => ['nome' => 'Esteira Fábrica 1', "local" => "Fábrica em Miguel Couto"]],
        ];

        foreach ($tipos as $tipo)
            EstoqueEsteira::firstOrCreate($tipo['where'], $tipo['fields_add_create']);
    }
}

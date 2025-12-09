<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $tipos = [
            [ 'where' => ['nome' => 'Sorvetes'], 'fields_add_create' => ['descricao' => null, 'ordem' => 1] ],
            [ 'where' => ['nome' => 'Açai'], 'fields_add_create' => ['descricao' => null, 'ordem' => 2] ],
            [ 'where' => ['nome' => 'Potes 1L'], 'fields_add_create' => ['descricao' => null, 'ordem' => 3] ],
            [ 'where' => ['nome' => 'Caixa Isopor'], 'fields_add_create' => ['descricao' => null, 'ordem' => 4] ],
        ];

        foreach ($tipos as $tipo)
            Categoria::firstOrCreate($tipo['where'], $tipo['fields_add_create']);

    }
}

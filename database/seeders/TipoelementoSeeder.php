<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tipoelemento;

class TipoelementoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
                
        $tipos = [
            ['where' => ['nome' => 'Sabores'] , 'fields_add_create' => ['descricao' => 'Produtos ligados as variações de sabores dos produtos']],
        ];

        foreach ($tipos as $tipo)
            Tipoelemento::firstOrCreate($tipo['where'], $tipo['fields_add_create']);
            
    }
}

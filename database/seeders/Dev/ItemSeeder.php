<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Produto;
use App\Models\Elemento;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if( Item::count() == 0 )
            foreach (Produto::all()->take(8) as $produto)
                foreach (Elemento::all()->random(random_int(2, 5)) as $elemento) 
                    Item::factory()
                        ->create([
                            'produto_id' => $produto->id,
                            'elemento_id' => $elemento->id
                    ]);
                
    }
}

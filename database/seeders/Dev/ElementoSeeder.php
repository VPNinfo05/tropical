<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use App\Models\Elemento;

class ElementoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if( Elemento::count() == 0 )
            Elemento::factory()->times(10)->create();            
    }
}

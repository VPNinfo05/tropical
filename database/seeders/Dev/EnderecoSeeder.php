<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use App\Models\Endereco;
use App\Models\User;


class EnderecoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if( Endereco::count() == 0 )
            foreach (User::all() as $user)        
                Endereco::factory()
                    ->times(random_int(1, 3))
                    ->create([
                        'user_id' => $user->id
                    ]);
        
    }
}

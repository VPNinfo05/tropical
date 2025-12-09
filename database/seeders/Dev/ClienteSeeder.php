<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if( Cliente::count() == 0 )
            foreach (User::all() as $user)
                Cliente::factory()
                    ->times(1)
                    ->create([
                        'user_id' => $user->id,
                    ]);
        
    }
}

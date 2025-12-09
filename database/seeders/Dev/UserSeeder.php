<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if( User::count() == 0 )
            User::factory()->times(2)->create();

            User::factory()->create([
                'name' => 'dev',
                'email' => 'dev@dev.com',
                'password' => bcrypt('dev')
            ]);
    }
}

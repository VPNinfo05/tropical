<?php

namespace Database\Seeders\Dev;

use Illuminate\Database\Seeder;
use DB;
use App\Models\Loja;
use App\Models\Funcionario;
use App\Models\User;
use Exception;

class FuncionarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {            
        Funcionario::factory()->create([
            'user_id' => User::where('name', 'dev')->first(),
            'loja_id' => Loja::first()->id,
            'perfil' => 'admin'
        ]); 
    }
}
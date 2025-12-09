<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;
use App\Models\Loja;
use App\Models\Funcionario;
use App\Models\User;
use App\Models\Cliente;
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
        try{
            
            DB::beginTransaction();

            $funcionarios = [
                ['name' => 'dev', 'email' => 'dev@dev.com', 'password' => bcrypt('dev') ],
                ['name' => 'admin', 'email' => 'admin@tropical.com', 'password' => bcrypt('admin@2021') ],
            ];

            $loja = Loja::first();
            
            if( $loja == null )
                $loja = Loja::factory()->create(['nome' => 'Matriz', 'cep' => '26070482']);
        
            foreach($funcionarios as $arr){
                
                if( User::whereName($arr['name'])->count() > 0 ) continue;
                
                $user = User::factory()->create($arr);
                
                Cliente::factory()->create([
                    'nome' => $user->name,
                    'status' => 1,
                    'user_id' => $user->id
                ]);

                Funcionario::create([
                    'user_id' => $user->id,
                    'loja_id' => $loja->id,
                    'perfil'  => 'admin'
                ]);
    
            }

            DB::commit();

        }catch(Exception $e){

            DB::rollback();
            throw $e;
        } 
        
    }
}
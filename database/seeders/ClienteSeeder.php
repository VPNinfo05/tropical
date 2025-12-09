<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use DB;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Endereco;
use Exception;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if ( Schema::hasTable('trop_tb_cliente') )
            foreach( DB::select("select * from trop_tb_cliente") as $item )
                $this->import( $item );
    }

    private function import($item)
    {
        try{
            
            if( User::whereName($item->NOME)->count() > 0 ) return;

            /**
            * Mapeamento feito no banco com a query [select status, count(*) as qtde from trop_tb_cliente group by status ]
            */
            $status_ativo_old = 'Ativo';

            DB::beginTransaction();
            /**
             * Criado com e-mail faker pois a base antiga não tem nenhum e-mail cadastrado
             */
            $user = User::factory()->create([
                'name' => $item->NOME
            ]);

            $cliente = Cliente::create([
                        'user_id'       => $user->id,
                        'nome'          => $user->name,
                        'documento'     => null,
                        'celular'       => $item->CELULAR,
                        'telefone'      => $item->TELEFONE,
                        'status'        => ($item->STATUS == $status_ativo_old)? 1 : 0,
                        'e_cliente_vip' => 0,
                        'e_grupo_deposito' => 0,
                    ]);

            $endereco = Endereco::create([
                'user_id' => $user->id,
                'nome' => 'Principal',
                'logradouro' => $item->LOGRADOURO,
                'numero' => $item->CPF,
                'bairro' => $item->BAIRRO,
                'cidade' => $item->CIDADE,
                'uf' => $this->uf_convert($item->UF),
                'cep' => $item->CEP,
                'complemento' => $item->EMAIL,
                'status' => ($item->STATUS == $status_ativo_old)? 1 : 0
            ]);

            DB::commit();

        }catch(Exception $e){

            DB::rollback();
            throw $e;
        }
        
    }

    private function uf_convert($uf)
    {
        try{
            
            $uf = trim($uf);
            /**
             * Mapeamento feito no banco com a query [select uf from trop_tb_cliente group by uf]
             */
            $tofrom = [
                '' => 'RJ',
                '...' => 'RJ',
                'RIO DE JANEIRO' => 'RJ',
                'RIO GRANDE DO NORTE' => 'RN',
                'RJ' =>'RJ',
                'RJ - Rio de Janeiro' => 'RJ',
                'RJ-' => 'RJ',
                'SANTA CATARINA' => 'SC',
                'SANTA RITA' => 'RJ'
            ];
    
            return array_key_exists($uf, $tofrom) ? $tofrom[$uf] : $uf;
            
        }catch(Exception $e){
            throw $e;
        }
    }
}
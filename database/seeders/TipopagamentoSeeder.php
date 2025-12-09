<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tipopagamento;

class TipopagamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $tipos = [
            [ 'where'=> ['nome' => 'Cartão Crédito'],  'fields_add_create' => ['descricao' => 'Pagamento com cartão de crédito']],
            [ 'where'=> ['nome' => 'Dinheiro'],  'fields_add_create' => ['descricao' => 'Pagamento em dinheiro']],
            [ 'where'=> ['nome' => 'Cartão Débito'],  'fields_add_create' => ['descricao' => 'Pagamento com cartão de débito']],
        ];

        foreach ($tipos as $tipo)
            Tipopagamento::firstOrCreate($tipo['where'], $tipo['fields_add_create']);
        
    }
}

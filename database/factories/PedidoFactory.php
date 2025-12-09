<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Endereco;
use Illuminate\Database\Eloquent\Factories\Factory;

class PedidoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Pedido::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $user = User::factory()->create();
        $cliente = Cliente::factory()->create(['user_id' => $user->id]);
        $endereco = Endereco::factory()->create(['user_id' => $user->id]);

        return [
            'cliente_id' => $cliente->id,  
            'endereco_id' => $endereco->id, 
            'data_pedido' => now(),
            'data_prev_entrega' => now(),
            'data_finalizado' => now(),
            'observacoes' => null,
            'subtotal' => 10,
            'desconto' => 1,
            'frete' => 2, 
            'total' => 11,
            'status' => 1,
        ];
    }
}

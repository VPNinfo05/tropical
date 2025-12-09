<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClienteFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Cliente::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => null,
            'nome' => $this->faker->name,
            'documento' => null,
            'celular' =>  $this->faker->e164PhoneNumber,
            'telefone' =>  $this->faker->e164PhoneNumber,
            'status' => 1,
            'e_cliente_vip' => 0,
            'e_grupo_deposito' => 1
        ];
    }
}

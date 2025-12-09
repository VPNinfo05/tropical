<?php

namespace Database\Factories;

use App\Models\Loja;
use Illuminate\Database\Eloquent\Factories\Factory;

class LojaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Loja::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nome' => $this->faker->word,
            'logradouro' => $this->faker->streetName,
            'numero' => $this->faker->buildingNumber,
            'bairro' => $this->faker->country,
            'cidade' => $this->faker->city,
            'uf' => $this->faker->stateAbbr,
            'cep' => $this->faker->postcode,
            'horario_inicio' => $this->faker->time('H:i:s'),
            'horario_final' => $this->faker->time('H:i:s'),
            'e_saida_entrega' => true  
        ];
    }
}

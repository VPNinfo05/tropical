<?php

namespace Database\Factories;

use App\Models\Tipopagamento;
use Illuminate\Database\Eloquent\Factories\Factory;

class TipopagamentoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Tipopagamento::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nome' => $this->faker->word,
            'descricao' => $this->faker->sentence(8, true)
        ];
    }
}

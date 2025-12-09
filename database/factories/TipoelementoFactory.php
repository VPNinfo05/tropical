<?php

namespace Database\Factories;

use App\Models\Tipoelemento;
use Illuminate\Database\Eloquent\Factories\Factory;

class TipoelementoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Tipoelemento::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nome' => $this->faker->word,
            'descricao' => $this->faker->sentence(8, true),
        ];
    }
}

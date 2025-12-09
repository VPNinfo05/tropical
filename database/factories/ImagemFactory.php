<?php

namespace Database\Factories;

use App\Models\Imagem;
use Illuminate\Database\Eloquent\Factories\Factory;

class ImagemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Imagem::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'produto_id' => null,
            'nome' => $this->faker->name,
            'path' => null,
            'descricao' => $this->faker->sentence(8, true)
        ];
    }
}

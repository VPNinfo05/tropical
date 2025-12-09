<?php

namespace Database\Factories;

use App\Models\Elemento;
use App\Models\Tipoelemento;
use Illuminate\Database\Eloquent\Factories\Factory;

class ElementoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Elemento::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'tipoelemento_id' => Tipoelemento::inRandomOrder()->first()->id,
            'nome' => $this->faker->unique()->word,
            'descricao' => $this->faker->sentence(8, true),
            'status' => $this->faker->boolean(85),
        ];
    }
}

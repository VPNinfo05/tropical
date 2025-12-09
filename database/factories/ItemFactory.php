<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Produto;
use App\Models\Elemento;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Item::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'produto_id' => null,
            'elemento_id' => null,
            'adicional' => $this->faker->randomFloat(2, 0, 5),
            'status' => $this->faker->boolean(85)
        ];
    }
}

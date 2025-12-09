<?php

namespace Database\Factories;

use App\Models\Produto;
use App\Models\Imagem;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class ProdutoFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Produto::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
            'nome' => $this->faker->unique()->word,
            'descricao' => $this->faker->sentence(8, true),
            'status' => $this->faker->boolean(85),
            'preco' => $this->faker->randomFloat(2, 2, 100),
            'e_destaque' => $this->faker->boolean(35)
        ];
    }
    public function configure()
    {
        return $this->afterCreating(function (Produto $produto) {
            $image = $this->faker->image(null, 96, 96, 'food', true, false, 'Sorvete');
            $imageFile = new File($image);
            Imagem::factory()->create([
                'produto_id' => $produto->id,
                'nome' => $produto->nome,
                'path' => Storage::disk('public')->putFile('images', $imageFile),
            ]);
        });
    }
}

<?php

namespace Database\Seeders\Dev;

use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Seeder;
use App\Models\Imagem;
use App\Models\Produto;
use App\Models\Item;
use Faker\Generator as Faker;

class ImagemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = new Faker;
        foreach(Produto::all() as $produto){
            Storage::put("produtos/{$produto->id}.jpg", $faker->imageUrl(640, 480));
            Imagem::factory()->create([
                'produto_id' => $produto->id,
                'nome' => $produto->nome,
                'diretorio' => Storage::path("produtos/{$produto->id}.jpg")
            ]);
        }
        foreach(Item::all() as $item){
            Storage::put("items/{$item->id}.jpg", $faker->imageUrl(640, 480));
            Imagem::factory()->create([
                'item_id' => $item->id,
                'nome' => $item->nome,
                'diretorio' => Storage::path("items/{$item->id}.jpg")
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Produto;

class ProdutoController extends Controller
{
    public function show(Produto $produto)
    {
        if ($produto->status === '0') abort (404);

        return view('produtos.show', [
            'produto' => $produto->load(['items' => function($query) {
                            return $query
                                ->join('elementos', 'items.elemento_id', '=', 'elementos.id')
                                ->select('items.*')
                                ->with('elemento')
                                ->where("items.status", ">=", 0)
                                ->orderBy('elementos.nome')
                                ->get();
                        }])
        ]);
    }
}

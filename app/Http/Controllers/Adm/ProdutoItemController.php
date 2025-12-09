<?php

namespace App\Http\Controllers\Adm;

use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Adm\StoreProdutoItemRequest;
use App\Http\Controllers\Controller;
use App\Models\Produto;
use App\Models\Item;
use App\Models\Elemento;
use Illuminate\Http\Request;
use DB;

class ProdutoItemController extends Controller
{
    public function create(Produto $produto)
    {
        $elementos = Elemento::whereDoesntHave('items', function (Builder $query) use ($produto) {
            $query->where('produto_id', $produto->id);
        })->get();
        return view('adm.produtos.items.create', [
            'produto' => $produto,
            'item' => new Item,
            'elementos' => $elementos
        ]);
    }
    public function store(StoreProdutoItemRequest $request, Produto $produto)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            Item::create([
                'produto_id' => $produto->id,
                'elemento_id' => $validated['elemento_id'],
                'status' => $validated['status'],
                'adicional' => 0
            ]);
            DB::commit();
            return redirect()->route('adm.produtos.edit', ['produto' => $produto]);
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar sabor!');
        }
    }
    public function edit(Produto $produto, Item $item)
    {
        $elementos = Elemento::whereDoesntHave('items', function (Builder $query) use ($produto) {
            $query->where('produto_id', $produto->id);
        })->get();
        $elementos->push($item->elemento);
        return view('adm.produtos.items.edit', [
            'produto' => $produto,
            'item' => $item,
            'elementos' => $elementos
        ]);
    }
    public function update(StoreProdutoItemRequest $request, Produto $produto, Item $item)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            $item->update([
                'elemento_id' => $validated['elemento_id'],
                'status' => $validated['status']
            ]);
            DB::commit();
            return redirect()->route('adm.produtos.edit', ['produto' => $produto]);
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao atualizar sabor!');        }
    }
}

<?php

namespace App\Http\Controllers\Adm\Estoque;

use App\Http\Controllers\Controller;
use App\Http\Requests\Adm\CreateEstoqueRequest;
use App\Http\Requests\Adm\StoreEstoqueRequest;
use App\Models\Categoria;
use App\Models\Elemento;
use App\Models\EstoqueEsteira;
use App\Models\EstoqueLog;
use App\Models\EstoquePeriodo;
use App\Models\Item;
use App\Models\Produto;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{

    public function index()
    {
        $logs = EstoqueLog::orderBy("created_at", "desc")->paginate();
        $categoriasNomes = explode(",", env("ESTOQUE_CATEGORIAS_PERMITIDAS"));
        $categoriasArray = Categoria::whereIn("nome", $categoriasNomes)
                                    ->get(["id"])
                                    ->map(fn($item) => $item->id)
                                    ->toArray();

        $elementos = Elemento::where("status",1)->whereHas("items", function($queryItems) use($categoriasArray){

            $queryItems->where("status",1)->whereHas('produto', function($queryProdutos) use($categoriasArray) {

                $queryProdutos->where("status",1)->whereIn("categoria_id", $categoriasArray);

            });

        })->get();

        $produtos = Produto::where("status",1)->whereIn("categoria_id", $categoriasArray)->orderBy("nome")->get();
        $estoqueperiodos = EstoquePeriodo::whereNull("fim")->get();
        $hostnames_ativos = [];

        foreach($estoqueperiodos as $item)
            array_push($hostnames_ativos, $item->hostname);


        $estoqueesteiras= (count($hostnames_ativos))
                            ? EstoqueEsteira::whereNotIn("hostname",$hostnames_ativos)->orderBy("nome")->get()
                            : EstoqueEsteira::orderBy("nome")->get();

        return view('adm.estoques.index', compact("logs","elementos", "produtos","estoqueesteiras","estoqueperiodos"));
    }

    /* Desativado pois no INDEX já ficou o botão para iniciar a esteira indo direto para POST STORE */
    public function create(CreateEstoqueRequest $request)
    {
        $validated = $request->validated();

        if( $validated["produto_id"] == "Selecione Produto" || $validated["estoque_esteira_id"] == "Selecione Esteira" )
            return redirect()->route('adm.estoques.index')->with('msg_error', 'Produto e Esteira são obrigatórios');

        $produto = Produto::find($validated["produto_id"]);
        $estoqueesteira = EstoqueEsteira::find($validated["estoque_esteira_id"]);

        return view('adm.estoques.create',[
            'produto' => $produto,
            'estoqueesteira' => $estoqueesteira,
            'categorias' => Categoria::all()
        ]);
    }

    public function store(StoreEstoqueRequest $request)
    {
        try {

            DB::beginTransaction();

                $validated = $request->validated();
                $estoqueesteira = EstoqueEsteira::find($validated["estoque_esteira_id"]);
                $elemento = Elemento::find($validated["elemento_id"]);
                $produto = Produto::find($validated["produto_id"]);
                $item = $produto->items()->where("elemento_id", $elemento->id)->where("status", 1)->first();

                if( $item == null )
                    throw new Exception("Sabor não encontrado ou não está mais ativo. Por favor verifique o cadastro e tente novamente", 1);

                $validated['item_id'] = $item->id;
                $validated['hostname'] = $estoqueesteira->hostname;
                $validated['nome'] = $estoqueesteira->nome;
                $validated['local'] = $estoqueesteira->local;
                $validated['inicio'] = now();

                $estoqueperiodo = EstoquePeriodo::create($validated);

            DB::commit();

            return redirect()->route('adm.estoques.edit', ['estoqueperiodo' => $estoqueperiodo])->with('success', 'Esteira ativa com sucesso!');

        } catch (Exception $e) {

            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao iniciar esteira! ' . $e->getMessage());
        }
    }


    public function edit(EstoquePeriodo $estoqueperiodo)
    {
        $item = $estoqueperiodo->item;
        $produto = $estoqueperiodo->produto;
        $estoqueesteira = $estoqueperiodo->estoqueEsteira;

        $logs = $estoqueperiodo->logs(15);

        return view('adm.estoques.edit',[
            'produto' => $produto,
            'item' => $item,
            'estoqueesteira' => $estoqueesteira,
            'estoqueperiodo' => $estoqueperiodo,
            'categorias' => Categoria::all(),
            'logs' => $logs
        ]);
    }

    public function update(EstoquePeriodo $estoqueperiodo)
    {
        try {

            DB::beginTransaction();

                $estoqueperiodo->update([ "fim" => now() ]);

            DB::commit();

            return redirect()->route('adm.estoques.edit', ['estoqueperiodo' => $estoqueperiodo])->with('success', 'Item atualizado com sucesso!');

        } catch (Exception $e) {

            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao atualizar item!');
        }
    }
}

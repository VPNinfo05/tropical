<?php

namespace App\Http\Controllers\Adm;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Adm\UpdateProdutoRequest;
use App\Http\Requests\Adm\StoreProdutoRequest;
use App\Models\Produto;
use App\Models\Imagem;
use App\Models\Categoria;
use Auth;
use DB;

class ProdutoController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth.adm');
        
    }

    public function index(Request $request)
    {
        if($request->has('search'))
        {
            $produtos = $this->search($request->input('search'));
        }
        else
        {
            $produtos = Produto::paginate(15);
        }
     
        return view('adm.produtos.index', compact('produtos'));
    }

    public function create()
    {
        return view('adm.produtos.create', [
            'produto' => new Produto, 
            'categorias' => Categoria::all()
        ]);
    }

    public function store(StoreProdutoRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            $produto = Produto::create(Arr::except($validated, ['foto']));
            $this->novaImagem($request, $produto);
            DB::commit();
            return redirect()->route('adm.produtos.edit', ['produto' => $produto])->with('success', 'Produto criado com sucesso!');
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar produto!');
        }
    }

    public function show(Produto $produto)
    {
        return redirect()->route('adm.produtos.edit', ['produto' => $produto]);
    }

    public function edit(Produto $produto)
    {
        $categorias = Categoria::all();
        return view('adm.produtos.edit', compact('produto', 'categorias'));
    }

    public function update(StoreProdutoRequest $request, Produto $produto)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            $produto->update(Arr::except($validated, ['foto']));
            if(optional($produto->imagem)->path)
            {
                $this->atualizaImagem($request, $produto);
            }else{
                $this->novaImagem($request, $produto);
            }
            DB::commit();
            return redirect()->route('adm.produtos.edit', ['produto' => $produto])->with('success', 'Produto atualizado com sucesso!');
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao atualizar produto!');
        }
    }

    public function destroy(Produto $produto)
    {

    }
    private function search($dados)
    {
        $query = Produto::query();

        $query->where('nome', 'like', "%{$dados['nome']}%");

        return $query->paginate(15);  
    }

    private function novaImagem($request, $produto)
    {
        try {
            if($request->file('foto'))
            { 
                $path = Storage::disk('public')->putFile('images', $request->file('foto'));
                $imagem = Imagem::create([
                    'produto_id' => $produto->id,
                    'nome'      => $produto->nome,
                    'descricao' => $produto->descricao,
                    'path'      => $path
                ]);
            }
        } catch (\Exception $e) {
            throw $e;
        }
    }

    private function atualizaImagem($request, $produto)
    {
        try {
            if($request->file('foto'))
            { 
                Storage::disk('public')->delete($produto->imagem->path);
                $path = Storage::disk('public')->putFile('images', $request->file('foto'));
                $produto->imagem->update([
                    'nome'      => $produto->nome,
                    'descricao' => $produto->descricao,
                    'path'      => $path
                ]);
            }
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
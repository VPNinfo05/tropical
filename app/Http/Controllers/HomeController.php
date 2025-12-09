<?php

namespace App\Http\Controllers;

use Auth;
use Cart;
use App\Models\User;
use App\Mail\Contato;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Services\ValorMinimo;
use App\Models\Valorminimorota;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\ContatoRequest;
use App\Models\Endereco;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpKernel\Exception\HttpException;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    public function home()
    {
        return redirect()->route('cardapio');
    }

    public function index()
    {
        return view('index');
    }

    public function contato(ContatoRequest $request)
    {

        try {
            $validated = $request->validated();

            Mail::to('contato@sorveteriatropical.app.br')
                ->send(new Contato($validated));

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            return response()->json(['msgErro' => $th->getMessage(), 'errors' => ['Servidor' => ['Houve um problema ao enviar o e-mail. Caso persista, procure o administrador do Site!']]], 500);
        }
    }

    public function cardapio(Request $request)
    {
        $categorias = Categoria::query()
            ->with(['produtos' => function ($query) {
                return $query
                    ->with('imagem')
                    ->where('status', 1)
                    ->orderByRaw('ISNULL(ordem), ordem ASC');
            }])
            ->whereHas('produtos', function ($query) {
                return $query
                    ->where('status', 1);
            })
            ->get();

        $outros = Produto::query()
            ->with('imagem')
            ->where('status', 1)
            ->whereNull('categoria_id')
            ->orderByRaw('ISNULL(ordem), ordem ASC')
            ->get();

        // Caso user logado vai setar já o valor mínimo
        $this->setValorMinimo($request, new Endereco);

        return view('cardapio', [
            'categorias'  => $categorias,
            'outros'      => $outros,
        ]);
    }

    public function searchProduto(Request $request)
    {
        $produtos = Produto::where('status', 1)->where('nome', 'like', "%{$request->input('nome')}%")->get();
        return view('search_produto', compact('produtos'));
    }

}

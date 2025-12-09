<?php

namespace App\Http\Controllers;

use Auth;
use App\Models\Endereco;
use Illuminate\Http\Request;
use App\Http\Requests\EntregaRequest;
use App\Services\ValorMinimo;

class EntregaController extends Controller
{
    public function index(Request $request)
    {
        return view('cart.entrega.index', [
            'enderecos' => Auth::user()->enderecos
                ->where('status', 1)
                ->each(fn ($item) => $item['valor_minimo'] = (new ValorMinimo($item->cep))())
        ]);
    }

    public function store(EntregaRequest $request)
    {
        try {

            $endereco = Endereco::find($request->endereco);

            $valorMinimo = $this->setValorMinimo($request, $endereco);

            if ( $valorMinimo === null ) {
                return redirect()->route('endereco.index')->withMessage("Por favor, cadastre um endereço para seguirmos com sua compra.");
            }

            $request->session()->put('endereco', $endereco);

            return redirect()->route('cart.pagamento.index');
        } catch (\Throwable $th) {
            return redirect()->back()->withInput()->withError($th);
        }
    }
}

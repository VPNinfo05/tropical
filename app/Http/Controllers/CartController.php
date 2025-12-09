<?php

namespace App\Http\Controllers;

use Auth;
use Exception;
use App\Models\Loja;
use App\Models\Endereco;
use App\Services\GoogleApi;
use Illuminate\Http\Request;
use App\Models\Valorminimorota;
use App\Http\Requests\CartRequest;

class CartController extends Controller
{
    public function index(Request $request)
    {
        // Caso user logado vai setar já o valor mínimo
        $valorMinimo = $this->setValorMinimo($request, new Endereco);

        return view('cart.index', [
            'valorMinimo' => $valorMinimo,
        ]);
    }

    public function store(CartRequest $request)
    {
        try {
            $request->session()->put('observacoes', $request->input('observacoes') );

            return redirect()->route('cart.entrega.index');
        } catch (Exception $e) {
            return redirect()->back()->withInput()->withError($e);
        }
    }

}

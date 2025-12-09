<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\Tipopagamento;
use App\Repositories\PedidoRepository;

class PagamentoController extends Controller
{
    public function index(Request $request)
    {
        return view('cart.pagamento.index', [
            'endereco'          => $request->session()->get('endereco'),
            'tipospagamento'    => Tipopagamento::all(),
            'data_prev_entrega' => PedidoRepository::get_data_prev_entrega(now())
        ]);
    }
}

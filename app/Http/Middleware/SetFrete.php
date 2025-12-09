<?php

namespace App\Http\Middleware;

use Auth;
use Cart;
use Closure;
use App\Models\Configuracao;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class SetFrete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $endereco       = $request->session()->get('endereco');

        $eGrupoDeposito = Auth::user()->cliente->e_grupo_deposito;
        $pedidos        = Auth::user()->cliente
                                    ->pedidos()
                                    ->when($endereco, function($query) use($endereco) {
                                        $query->where("endereco_id", $endereco->id);
                                    })
                                    ->get();

        $temPedidosEmAndamento = count($pedidos)
            ? $this->getPedidoAberto($pedidos, $endereco)
            : null;

        $frete = $eGrupoDeposito || $temPedidosEmAndamento
            ? 0
            : optional(Configuracao::firstWhere('nome', 'frete'))->valor ?? 0;

        $condition = new \Darryldecode\Cart\CartCondition(array(
            'name'   => 'Frete',
            'type'   => 'shipping',
            'target' => 'total',
            'value'  => "+$frete",
            'order'  => 2
        ));

        Cart::condition($condition);

        return $next($request);
    }

    private function getPedidoAberto($pedidos, $endereco)
    {
        return $pedidos->whereIn('status', ['em_andamento', 'confirmar', 'recebido'])
                ->first();
    }
}

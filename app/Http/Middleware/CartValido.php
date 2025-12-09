<?php

namespace App\Http\Middleware;

use Cart;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartValido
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
        $pedidoMinimo = $request->session()->get('valor_minimo');

        if( $pedidoMinimo === null )
            return redirect()->route('endereco.index')->withMessage("Por favor, cadastre um endereço para seguirmos com sua compra.");

        $temPedidosEmAndamento = Auth::user()->cliente->pedidos->whereIn('status', ['em_andamento', 'confirmar', 'recebido'])->first();

        if ($temPedidosEmAndamento) {
            $pedidoMinimo = 0;
        }

        if (empty(Cart::getContent()) || Cart::getSubtotal() < $pedidoMinimo) {
            return redirect()->route('cart.index')->withMessage("O pedido mínimo é de R$ {$pedidoMinimo}");
        }

        return $next($request);
    }
}

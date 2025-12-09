<?php

namespace App\Http\Middleware;

use Closure;
use Cart;
use App\Models\Configuracao;
use Illuminate\Http\Request;
use Auth;

class SetGrupoDeposito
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

        $eGrupoDeposito = Auth::user()->cliente->e_grupo_deposito;
        $condition      = Cart::getCondition('GrupoDeposito');

        if ($eGrupoDeposito) {
            $this->applyCondition();
        }

        if ($condition && !$eGrupoDeposito) {
            Cart::removeCartCondition('GrupoDeposito');
        }

        return $next($request);
    }

    private function applyCondition()
    {
        $percentual = optional(Configuracao::firstWhere('nome', 'percentual_grupo_deposito'))->valor * 100;

        if (!$percentual) {
            return;
        }

        $condition = new \Darryldecode\Cart\CartCondition(array(
            'name'   => 'GrupoDeposito',
            'type'   => 'discount',
            'target' => 'total',
            'value'  => "-$percentual%",
            'order'  => 1
        ));

        Cart::condition($condition);
    }
}

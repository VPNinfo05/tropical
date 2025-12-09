<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;

class TelefoneRequired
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

        if( Auth::user()->cliente->celular == null ) return redirect(route('users.edit'))->with('error', "Celular é obrigatório para fazer o pedido.");

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthAdm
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
        if( $request->user() == null ) return redirect()->route('adm.index');
        if ( $request->user()->funcionario == null ) return redirect()->route('adm.index');

        return $next($request);
    }
}

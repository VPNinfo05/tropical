<?php

namespace App\Http\Controllers;

use App\Models\Endereco;
use App\Services\ValorMinimo;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $repository;

    public function setValorMinimo(Request $request, Endereco $endereco)
    {
        $valorMinimo = null;

        if (Auth::check()){

            $valor = $this->getValorMinimo($request, $endereco);

            /**
             * Caso o cliente tenha algum pedido ainda em andamento
             * colocar o valor minimo como zero pois será entregue junto
             */
            $valorMinimo = Auth::user()->cliente->pedidos->whereIn('status', ['em_andamento', 'confirmar', 'recebido'])->first()
                ? 0
                : $valor;

            if( $valorMinimo !== null ){
                $request->session()->put('valor_minimo', $valorMinimo);
            }

        }

        return $valorMinimo;
    }

    public function getValorMinimo(Request $request, Endereco $endereco)
    {
        $valorMinimoPadrao = null; // Valorminimorota::min('valor_minimo') ?? 0;

        if (!Auth::check())
            return null;

        // Endereço
        if( $endereco->cep == null ){

            if( $request->session()->get('valor_minimo') !== null ){

                return $request->session()->get('valor_minimo');

            }else{

                $pedidos = optional(Auth::user()->cliente)->pedidos;

                $endereco = $this->get_endereco_by_pedidos($pedidos);

                if ($endereco == null ){
                    $endereco = Auth::user()->enderecos()->where("status", 1)->first();
                }
            }

        }

        return ($endereco)? (new ValorMinimo($endereco->cep))(): null;
    }

    private function get_endereco_by_pedidos($pedidos)
    {
        if (count($pedidos) === 0) return null;

        if ($pedidos->whereIn('status', ['em_andamento', 'confirmar', 'recebido'])->count() == 0 ) return null;

        $endereco = Auth::user()->cliente->pedidos()->whereIn('status', ['em_andamento', 'confirmar', 'recebido'])->latest()->first()->endereco;

        return ($endereco->status) ? $endereco : null;
    }
}

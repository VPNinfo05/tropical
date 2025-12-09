<?php

namespace App\Http\Controllers\Adm;


use Auth;
use App\Models\User;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\PedidoRepository;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(PedidoRepository $repository)
    {
        $this->middleware('auth.adm');
        $this->repository = $repository;
    }

    public function index()
    {
        $tab_contadores = $this->repository->query_contadores_pedidos();

        return view('adm.home', [
            'pedidos' => Pedido::latest()->paginate(15),
            //'clientes' => $tab_contadores[2]->paginate(15), 
            'indicadores' => [
                'pedidos_andamento_total'    => $tab_contadores[3]->count(),
                'pedidos_andamento_deposito' => $tab_contadores[1]->count(),
                'pedidos_andamento_vip'      => $tab_contadores[2]->count(),
                'pedidos_finalizados'        => $tab_contadores[5]->count(),
                'pedidos_confirmar'          => $tab_contadores[4]->count(),
                'pedidos_cancelados'         => $tab_contadores[6]->count()]
            ]); 
    }

}

<?php

namespace App\Http\Controllers\Adm;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\PedidoRepository;
use App\Http\Requests\Adm\UpdatePedidoRequest;
use App\Http\Requests\Adm\IndexPedidoRequest;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\User;
use Auth;
use DB;

class PedidoController extends Controller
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

    public function index(IndexPedidoRequest $request)
    {
        $search = $request->has('search')
            ?  $request->input('search')
            :  [];
        //$clientes = $this->repository->query_pedidos_status_groupby_clientes($request)->paginate(15);
        $tabs = $this->repository->index_tab_contadores($search);
        $tab_active_id = $this->repository->index_tab_active($request);

        return view('adm.pedidos.index', compact('tabs', 'tab_active_id')); // compact('clientes', 'tabs', 'tab_active_id'));
    }

    public function show(Pedido $pedido)
    {
        return redirect()->route('adm.pedidos.edit', ['pedido' => $pedido->id]);
    }

    public function edit(Pedido $pedido)
    {
        $produtos = $this->repository->query_itens_groupby_produtos($pedido);
        return view('adm.pedidos.edit', ['pedido' =>  $pedido, 'produtos' => $produtos]);
    }

    public function update(UpdatePedidoRequest $request, Pedido $pedido)
    {
        try {

            DB::beginTransaction();

            $validated = $request->validated();

            $pedido->status = $validated['pedido']['status'];
            $pedido->data_prev_entrega = $validated['pedido']['data_prev_entrega'] . " " . substr($pedido->data_prev_entrega, 11);
            $pedido->data_finalizado   = $validated['pedido']['data_finalizado'] . " " . substr($pedido->data_finalizado, 11);
            $pedido->save();

            $produtos = $this->repository->query_itens_groupby_produtos($pedido);

            DB::commit();

            return view('adm.pedidos.edit', ['pedido' =>  $pedido, 'produtos' => $produtos])->with('success', 'Atualizado com Sucesso!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', $e->getMessage());
        }
    }

    public function impressao(Pedido $pedido)
    {
        if (in_array($pedido->status, ['recebido', 'confirmar'])) {
            $pedido->status = "em_andamento";
            $pedido->save();
        }

        $produtos = $this->repository->query_itens_groupby_produtos($pedido);
        return view('adm.pedidos.impressao', compact('pedido', 'produtos'));
    }

    public function proxDiaUtil(Request $request)
    {
        try {
            $dataFinalizado = $this->repository->proximo_dia_util($request->data);
            return response()->json([
                'dataFinalizado'    => date('Y-m-d', strtotime($dataFinalizado))
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'dataFinalizado'    => $th->getMessage()
            ], 500);
        }
    }
}

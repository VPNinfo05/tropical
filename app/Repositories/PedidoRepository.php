<?php

namespace App\Repositories;

use Carbon\Carbon;
use App\Models\Loja;
use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Requests\Adm\IndexPedidoRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PedidoRepository
{

    protected $tabs;
    protected $search;

    public function __construct()
    {
        /**
         * deposito = 1 ( Filtrar os Clientes do Grupo de Deposito )
         * deposito = 0 ( Filtrar os Clientes que não são do Grupo  )
         * deposito = -1 ( Para não filtrar o campo do Grupo )
         */
        $this->tabs = [
            ['nome' => 'pedido a confirmar', 'tab_id' => 0, 'status' => 'confirmar',    'deposito' => -1, 'vip' => -1, 'closed_today' => false],
            ['nome' => 'recebido', 'tab_id' => 1, 'status' => 'recebido',     'deposito' => -1, 'vip' => -1, 'closed_today' => false],
            ['nome' => 'grupo depósito', 'tab_id' => 2, 'status' => 'em_andamento', 'deposito' => 1, 'vip' => -1, 'closed_today' => false],
            ['nome' => 'cliente vip', 'tab_id' => 3, 'status' => 'em_andamento', 'deposito' => 0, 'vip' => 1, 'closed_today' => false],
            ['nome' => 'em andamento', 'tab_id' => 4, 'status' => 'em_andamento', 'deposito' => -1, 'vip' => -1, 'closed_today' => false],
            ['nome' => 'em entrega', 'tab_id' => 5, 'status' => 'em_entrega', 'deposito' => -1, 'vip' => -1, 'closed_today' => false],
            ['nome' => 'retirado', 'tab_id' => 6, 'status' => 'retirado',   'deposito' => -1, 'vip' => -1, 'closed_today' => false],
            ['nome' => 'finalizado', 'tab_id' => 7, 'status' => 'finalizado',   'deposito' => -1, 'vip' => -1, 'closed_today' => true],
            ['nome' => 'cancelado', 'tab_id' => 8, 'status' => 'cancelado',    'deposito' => -1, 'vip' => -1, 'closed_today' => true],
        ];
    }

    public function query_itens_groupby_produtos(Pedido $pedido)
    {
        // Pega os produtos de todos os itens do pedido
        return Produto::whereHas('pedidoitems', function (Builder $query) use ($pedido) {
            $query->where('pedido_id', $pedido->id);
            // Inclui em cada produto os items que fazem parte do pedido
        })->with(['pedidoitems' => function ($query) use ($pedido) {
            $query->where('pedido_id', $pedido->id);
        }])->get();

        return Produto::whereHas('items', function ($queryItem) use ($pedido) {
            $queryItem->whereHas('pedidoitems', function ($queryPedidoItem) use ($pedido) {
                $queryPedidoItem->where('pedido_id', $pedido->id);
            });
        })->with(['items' => function ($queryItem) use ($pedido) {
            $queryItem->whereHas('pedidoitems', function ($queryPedidoItem) use ($pedido) {
                $queryPedidoItem->where('pedido_id', $pedido->id);
            })->with(['pedidoitems' => function ($queryPedidoItem) use ($pedido) {
                $queryPedidoItem->where('pedido_id', $pedido->id);
            }]);
        }])->get();
    }

    /**
     * Request do Pedido::Index
     * IndexPedidoRequest vazio filtrar status = em_andamento, grupo_deposito = 1, vip = 0
     */
    public function query_pedidos_status_groupby_clientes(IndexPedidoRequest $request)
    {
        $validated = $request->validated();

        $status = array_key_exists('status', $validated) ? $validated['status'] : 'em_andamento';
        $status = $status ?? 'em_andamento';

        $deposito = array_key_exists('deposito', $validated) ? $validated['deposito'] : 1;
        $vip = array_key_exists('vip', $validated) ? $validated['vip'] : 0;

        return $this->query_pedidos_groupby_clientes($status, $deposito, $vip);
    }

    private function getPedido($search)
    {
        try {
            $pedido = null;

            if(isset($search['pedido']))
                if( intval($search['pedido']) > 0 )
                    return Pedido::find($search['pedido']);

            return $pedido;

        } catch (\Throwable $th) {
            return null;
        }
    }

    /**
     * Caso não queira filtrar grupo deposito ou vip passar valor -1
     */
    private function query_pedidos_groupby_clientes($status, $deposito, $vip, $closed_today = false)
    {
        $search = $this->search
            ? $this->search
            : [];

        $pedido = $this->getPedido($search);

        $query =  Cliente::whereHas('pedidos', function ($queryPedidos) use ($status, $closed_today, $search, $pedido) {

            $queryPedidos->where('status', "$status");

            if(isset($pedido)){
                $queryPedidos->whereId($pedido->id);
            }else if (isset($search['data_inicio']) && isset($search['data_final'])) {
                $queryPedidos->whereBetween('data_pedido', [$search["data_inicio"] . " 00:00:00", $search["data_final"] . " 23:59:59"]);
            } else if (isset($search['data_inicio'])) {
                $queryPedidos->whereBetween('data_pedido', [$search["data_inicio"] . " 00:00:00", $search["data_inicio"] . " 23:59:59"]);
            } else if ($closed_today && in_array($status, ['finalizado', 'cancelado'])) {
                $queryPedidos->whereBetween('updated_at', [substr(now(), 0, 10) . " 00:00:00", now()]);
            }

            $queryPedidos->orderByDesc("created_at");

        })->with('pedidos', function ($queryPedidos) use ($status, $closed_today, $search, $pedido) {

            $queryPedidos->where('status', "$status");

            if(isset($pedido)){
                $queryPedidos->whereId($pedido->id);
            }else if (isset($search['data_inicio']) && isset($search['data_final'])) {
                $queryPedidos->whereBetween('data_pedido', [$search["data_inicio"] . " 00:00:00", $search["data_final"] . " 23:59:59"]);
            } else if (isset($search['data_inicio'])) {
                $queryPedidos->whereBetween('data_pedido', [$search["data_inicio"] . " 00:00:00", $search["data_inicio"] . " 23:59:59"]);
            } else if ($closed_today && in_array($status, ['finalizado', 'cancelado'])) {
                $queryPedidos->whereBetween('updated_at', [substr(now(), 0, 10) . " 00:00:00", now()]);
            }
            $queryPedidos->orderByDesc("created_at");
        });

        if ($deposito != -1)
            $query = $query->where('e_grupo_deposito', $deposito);

        if ($vip != -1)
            $query = $query->where('e_cliente_vip', $vip);

        if (array_key_exists("nome", $search)){

            // Nome e Celular estão na Model Cliente
            // Email está na Model users
            $usersByEmail = User::whereRaw('upper(email) like "%'.strtoupper($search['nome']).'%"')
                                ->get(["id"])
                                ->map(function($i){return $i->id;})
                                ->toArray();

            $sqlRawUser = count($usersByEmail)? "or clientes.user_id in (".implode(",", $usersByEmail).")" : "";

            $query = $query
                        ->whereRaw(
                            '('.
                             ' upper(nome) like "%'.strtoupper($search["nome"]).'%"'.
                             ' or upper(celular) like "%'.strtoupper($search["nome"]).'%"'.
                             $sqlRawUser .
                             ')'
                        );

        }

        return $query;
    }

    public function query_contadores_pedidos(array $search = [])
    {
        $contadores = [];

        foreach ($this->tabs as $filters)
            $contadores[$filters['tab_id']] = $this->query_pedidos_groupby_clientes($filters['status'], $filters['deposito'], $filters['vip'], $filters['closed_today']);

        return $contadores;
    }

    public function index_tab_contadores(array $search = [])
    {
        $contadores = [];
        $this->search = $search;

        $querys = $this->query_contadores_pedidos();
        foreach ($this->tabs as $filters){

            $query = $querys[$filters['tab_id']];
            $orderIds = $this->orderByCliente($query);

            // MySQL possiu uma função ORDER BY (FIELD(id, 2,5,10,3) onde posso passar a lista como quero que fique ordenado
            $ordered = $query->orderByRaw(DB::raw("FIELD(id, ".$orderIds." )"));

            array_push($contadores, [
                'filters' => $filters,
                'clientes' => $ordered->paginate(15)->appends(['tab' => $filters['tab_id']]),
                'route' => route('adm.pedidos.index',  array_filter($filters, function ($i) {
                    return $i != 'nome';
                }, ARRAY_FILTER_USE_KEY))
            ]);
        }

        return $contadores;
    }

    /**
     * Listar os IDs dos clientes ordenados
     * pelo maior created at do pedido,
     * pois o cliente pode ter mais de 1 pedido
     */
    public function orderByCliente($query)
    {
        $clientes = $query->get()->sortBy([
            fn (Cliente $a, Cliente $b) => $a->pedidos->max("created_at") <=> $b->pedidos->max("created_at"),
        ]);

        $ids = $clientes->map( fn($cliente) => $cliente->id )->toArray();

        return implode(",", $ids);
    }

    public function index_tab_active(IndexPedidoRequest $request)
    {
        $v = $request->validated();
        $filtered = [];

        if (array_key_exists('tab_id', $v))
            $filtered = array_filter($this->tabs, function ($t) use ($v) {
                return $t['tab_id'] == $v['tab_id'];
            });

        if (count($filtered))
            $filtered = array_values($filtered);

        return (count($filtered)) ? $filtered[0]['tab_id'] : 1;
    }

    public static function proximo_dia_util(string $date_start)
    {
        try {
            $loja = Loja::where('e_saida_entrega', true)->firstOrFail();
            $horarios = $loja->horarios;

            $date_start = new Carbon($date_start);
            $prox_dia = $date_start->addDay();
            $prox_dia_util = null;

            do {
                $horario = $horarios->firstWhere('dia_da_semana', $prox_dia->dayOfWeek); // 0 = Segunda 1 =dayOfWeek
                if ($horario->status) {
                    $prox_dia_util = $prox_dia;
                } else {
                    $prox_dia->addDay();
                }
            } while ($prox_dia_util == null);

            return $prox_dia_util;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function get_data_prev_entrega(string $data_pedido)
    {
        return Self::proximo_dia_util($data_pedido);
    }

    public static function get_data_finalizado(string $data_pedido)
    {
        $data_prevista = Self::get_data_prev_entrega($data_pedido);
        return Self::proximo_dia_util($data_prevista);
    }
}

<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use Cart;
use Carbon\Carbon;

use App\Models\Loja;
use App\Models\User;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\Endereco;
use App\Models\Pagamento;
use App\Models\Pedidoitem;
use Illuminate\Http\Request;
use App\Models\Tipopagamento;
use Illuminate\Support\Facades\Cache;
use App\Repositories\PedidoRepository;
use App\Http\Requests\StorePedidoRequest;
use Illuminate\Database\Eloquent\Builder;

class PedidoController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Pedido::class, 'pedido');
    }
    public function index()
    {
        return view('pedidos.index', [
            'pedidos' => Auth::user()->cliente->pedidos()->latest()->get()
        ]);
    }
    public function store(StorePedidoRequest $request)
    {
        try {
            $validated = $request->validated();
            $data_pedido = now();

            DB::beginTransaction();

            $pedido = Pedido::create([
                'cliente_id'        => Auth::user()->cliente->id,
                'endereco_id'       => $request->session()->pull('endereco')['id'],
                'data_pedido'       => $data_pedido,
                'data_prev_entrega' => null,
                'data_finalizado'   => null,
                'observacoes'       => $request->session()->pull('observacoes') ?? null,
                'subtotal'          => Cart::getSubtotal(),
                'desconto'          => optional(Cart::getCondition('GrupoDeposito'))->getCalculatedValue(Cart::getSubtotal()) ?? 0,
                'frete'             => optional(Cart::getCondition('Frete'))->getValue() ?? 0,
                'total'             => Cart::getTotal(),
                'status'            => 'recebido'
            ]);

            foreach (Cart::getContent() as $produto) {

                // Se o produto não possuir sabores, cria uma row sem item_id
                if (count($produto->attributes->items) === 0) {
                    Pedidoitem::create([
                        'pedido_id'      => $pedido->id,
                        'produto_id'     => $produto->id,
                        'item_id'        => null,
                        'quantidade'     => $produto->quantity,
                        'preco_unitario' => $produto->price,
                        'subtotal'       => $produto->quantity * $produto->price,
                        'desconto'       => 0,
                        'total'          => $produto->quantity * $produto->price,
                    ]);

                    // Se o produto possuir sabores, faz um loop nos items e cria rows com o item_id/
                } else {
                    foreach ($produto->attributes->items as $item) {
                        Pedidoitem::create([
                            'pedido_id'      => $pedido->id,
                            'produto_id'     => $produto->id,
                            'item_id'        => $item['id'],
                            'quantidade'     => $item['quantidade'],
                            'preco_unitario' => $produto->price,
                            'subtotal'       => $item['quantidade'] * $produto->price,
                            'desconto'       => 0,
                            'total'          => $item['quantidade'] * $produto->price,
                        ]);
                    }
                }
            }
            // Criação dos meios de pagamento do pedido
            foreach ($request->input('tipo_pagamento') as $tipoPagamento) {
                Pagamento::create([
                    'pedido_id'        => $pedido->id,
                    'tipopagamento_id' => $tipoPagamento,
                    'total_pago'       => Cart::getTotal()
                ]);
            }

            DB::commit();

            $request->session()->forget('valor_minimo');

            Cart::clear();

            return redirect()->route('pedidos.show', ['pedido' => $pedido])->withSucesso(true);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withError($th);
        }
    }

    public function show(Pedido $pedido)
    {
        return view('pedidos.show', [
            'pedido' => $pedido,
        ]);
    }

    public function detalhes(Pedido $pedido)
    {
        if (Auth::user()->cannot('viewDetalhes', $pedido)) {
            abort(403);
        }
        return view('pedidos.detalhes', [
            'pedido' => $pedido,
            'produtos' =>  $this->query_itens_groupby_produtos($pedido)
        ]);
    }
    public function cancelar(Pedido $pedido)
    {
        try {
            if ($pedido->cliente_id != Auth::user()->cliente->id) {
                new Exception('Pedido não pertence ao usuário!');
            }
            if ($pedido->status == "confirmar" || $pedido->status == "recebido") {
                $pedido->update([
                    'status' => 'cancelado'
                ]);
            }
            return redirect()->route('pedidos.index');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Não foi possível cancelar o pedido.')->withInput();
        }
    }

    public function query_itens_groupby_produtos(Pedido $pedido)
    {
        // Filtra os produtos que estão inclusos no pedido
        $produto = Produto::whereHas('pedidoitems', function (Builder $query) use ($pedido) {
            $query->where('pedido_id', $pedido->id);
            // Inclui em cada produto os items que fazem parte do pedido
        })->with(['pedidoitems' => function ($query) use ($pedido) {
            $query->where('pedido_id', $pedido->id);
        }])->get();
        return $produto;
    }

    private function getPedidoStatus()
    {
        $loja = Loja::where('e_saida_entrega', true)->firstOrFail();

        $dia_da_semana = Carbon::now()->dayOfWeek;
        $horario = $loja->horarios->firstWhere('dia_da_semana', $dia_da_semana);

        $hora = date('H:i');

        if ($horario->status && $hora >= $horario->hora_inicio && $hora <= $horario->hora_final) {
            return 'recebido';
        } else {
            return 'confirmar';
        }
    }
}

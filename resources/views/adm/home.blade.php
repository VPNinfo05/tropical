@extends('layouts.adm')

@section('content')

    <div class="p-3">
        <div class="grid grid-cols-6 gap-2 rounded ">

            <div class="bg-white border-b-4 border-primary py-2 rounded-t-lg">
                <p class="text-center text-3xl text-primary pt-2">{{ $indicadores['pedidos_andamento_total'] }}</p>
                <p class="text-center text-xs text-primary">Pedidos em andamento</p>
            </div>

            <div class="bg-white border-b-4 border-primary py-2 rounded-t-lg">
                <p class="text-center text-3xl text-primary pt-2">{{ $indicadores['pedidos_andamento_deposito'] }}</p>
                <p class="text-center text-xs text-primary">Pedidos Depósito em andamento</p>
            </div>
            <div class="bg-white border-b-4 border-primary py-2 rounded-t-lg">
                <p class="text-center text-3xl text-primary pt-2">{{ $indicadores['pedidos_andamento_vip'] }}</p>
                <p class="text-center text-xs text-primary">Pedidos VIP em andamento</p>
            </div>
            <div class="bg-white border-b-4 border-primary py-2 rounded-t-lg">
                <p class="text-center text-3xl text-primary pt-2">{{ $indicadores['pedidos_finalizados'] }}</p>
                <p class="text-center text-xs text-primary">Pedidos finalizados hoje</p>
            </div>
            <div class="bg-white border-b-4 border-indicadoramarelo py-2 rounded-t-lg">
                <p class="text-center text-3xl text-indicadoramarelo pt-2">{{ $indicadores['pedidos_confirmar'] }}</p>
                <p class="text-center text-xs text-indicadoramarelo">Pedidos a confirmar</p>
            </div>
            <div class="bg-white border-b-4 border-indicadorvermelho py-2 rounded-t-lg">
                <p class="text-center text-3xl text-indicadorvermelho pt-2">{{ $indicadores['pedidos_cancelados'] }}</p>
                <p class="text-center text-xs text-indicadorvermelho">Pedidos cancelados hoje</p>
            </div>
        </div>

        <p class="my-5 text-gray-600 text-3x1 font-bold roboto">
            Últimos Pedidos
        </p>

        <table class="w-full text-center bg-white roboto">
            <thead>
                <tr class="bg-secondary text-white">
                    <th class="w-24">Cód.</th>
                    <th>Criado em</th>
                    <th>Previsão de Entrega</th>
                    <th>Finalizado em</th>
                    <th>Total</th>
                    <th>Qtd. Itens</th>
                    <th>Status</th>
                    <th class="w-32"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pedidos as $pedido)
                    <tr class="h-10 border-b ">
                        <td class="text-primary border-r">
                            <a href="{{ route('adm.pedidos.edit', ['pedido' => $pedido->id]) }}">
                                #{{ $pedido->id }}
                            </a>
                        </td>
                        <td class="border-r">
                            {{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pedido->data_pedido)->format('d/m/Y H:i') }}
                        </td>
                        <td class="border-r">
                            @php
                                $entrega_carbon = '';
                                if ($pedido->data_prev_entrega) {
                                    $entrega_carbon = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pedido->data_prev_entrega)->format('d/m/Y H:i');
                                }
                            @endphp
                            {{ $entrega_carbon }}
                        </td>
                        <td class="border-r">
                            @php
                                $finalizado_carbon = '';
                                if ($pedido->data_finalizado) {
                                    $finalizado_carbon = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pedido->data_finalizado)->format('d/m/Y H:i');
                                }
                            @endphp
                            {{ $finalizado_carbon }}
                        </td>
                        <td class="border-r">
                            R$ @brl($pedido->total)
                        </td>
                        <td class="border-r">
                            {{ $pedido->pedidoitems->count() }}
                        </td>
                        <td class="border-r">
                            {{ $pedido::STATUS[$pedido->status] }}
                        </td>
                        @if ($pedido->data_prev_entrega)
                            <td>
                                <a class="p-2 bg-primary text-sm text-white border-1 rounded uppercase tracking-wider"
                                    target="_blank" href="{{ route('adm.pedidos.impressao', ['pedido' => $pedido]) }}"
                                    role="button">
                                    Imprimir
                                </a>
                            </td>
                        @endif
                    </tr>

                @empty
                    <tr>
                        <td colspan="8">Dados não encontrados</td>
                    </tr>
                @endforelse

            </tbody>

        </table>
        <div class="p-2 w-full text-center roboto">
            {{ $pedidos->appends(Request::except('_token'))->links() }}
        </div>
    </div>
@endsection

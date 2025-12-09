
@props(['clientes' => []])

<table class=" w-full text-center bg-white roboto">
    <thead>
        <tr class="bg-secondary text-white">
            <th>Cod Pedido</th>
            <th>Data Pedido</th>
            <th>Data Prevista Entrega</th>
            <th>Data Finalizado</th>
            <th>R$ Total</th>
            <th>Qtde Itens</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($clientes as $cliente)
            <tr class="h-8 bg-gray-200">
                <td class="text-left font-bold pl-3 border border-gray-400">{{$cliente->nome}}</td>
                <td colspan="7" class="border border-gray-400"><hr></td>
            </tr>
            @foreach ($cliente->pedidos as $pedido)
                <tr class="border-b border-t h-10">
                    <td class="text-primary border-r">
                        <a href="{{route('adm.pedidos.edit', ['pedido' => $pedido->id])}}">
                            #{{$pedido->id}}
                        </a>
                    </td>
                    <td class="border-r">{{ \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pedido->data_pedido)->format('d/m/Y H:i') }}</td>
                    <td class="border-r">
                    @php
                         $entrega_carbon = '';
                         if( $pedido->data_prev_entrega ) $entrega_carbon = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pedido->data_prev_entrega)->format('d/m/Y H:i');
                        @endphp
                        {{ $entrega_carbon }}
                    </td>
                    <td class="border-r">
                         @php
                         $finalizado_carbon = '';
                         if( $pedido->data_finalizado ) $finalizado_carbon = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $pedido->data_finalizado)->format('d/m/Y H:i');
                        @endphp
                        {{ $finalizado_carbon }}
                    <td class="border-r">{{$pedido->total}}</td>
                    <td class="border-r">{{$pedido->pedidoitems->count()}}</td>
                    <td class="border-r">{{$pedido::STATUS[$pedido->status]}}</td>
                    @if ($pedido->data_prev_entrega)
                        <td class="border-r"><a class="p-2 bg-primary text-sm text-white border-1 rounded uppercase tracking-wider" target="_blank" href="{{route('adm.pedidos.impressao', ['pedido' => $pedido]) }}" role="button" > Imprimir </a></td>
                    @endif
                </tr>
            @endforeach

        @empty
            <tr>
                <td colspan="8">Dados não encontrados</td>
            </tr>
        @endforelse

    </tbody>

</table>
<div class=" w-full text-center roboto">
    {{ $clientes->appends(Request::except('_token'))->links() }}
</div>

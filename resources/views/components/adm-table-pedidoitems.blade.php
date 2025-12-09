
@props(['produtos' => []])

<table class="my-5 p-2 w-full text-center bg-white roboto">
    <thead>
        <tr class="bg-secondary text-white">
            <th></th>
            <th>Produto</th>
            <th>Preço Unit.</th>
            <th>Items</th>
            <th>Qtde</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($produtos as $produto)
            <tr>
                <td class="text-red-500"  >
                    <span class="material-icons">
                        delete_forever
                    </span>
                </td>
                <td>{{$produto->nome}}</td>
                <td>R$ {{$produto->pedidoitems->first()->preco_unitario}}</td>
                <td>
                    @php
                        $quantidadeItems = 0;
                    @endphp
                    
                    @foreach ($produto->pedidoitems as $pedidoitem)
                        
                        @if ($pedidoitem->item)
                            {{ $pedidoitem->item->elemento->nome }}   
                        @else
                            {{ $pedidoitem->produto->nome }}   
                        @endif

                        <span class="text-red-600"> 
                            = {{number_format($pedidoitem->quantidade, 0)}}
                        </span>
                        @if (!$loop->last)
                            ;
                        @endif
                        @php
                            $quantidadeItems += number_format($pedidoitem->quantidade, 0); 
                        @endphp
                    @endforeach

                </td>
                <td>{{$quantidadeItems}}</td>
                <td>R$ {{$quantidadeItems * $produto->pedidoitems->first()->preco_unitario}}</td>
                                
            </tr>

        @empty
            <tr>
                <td colspan="6">Dados não encontrados</td>
            </tr>
        @endforelse

    </tbody>

</table>
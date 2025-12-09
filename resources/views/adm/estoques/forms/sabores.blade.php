<x-adm-section-diviser>
    Sabores
</x-adm-section-diviser>

<table class="w-full text-center bg-white roboto">
    <thead>
        <tr class="bg-secondary text-white">
            <th>ID</th>
            <th>Nome</th>
            <th>Status</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($produto->items as $item)
            <tr>
                <td><a href="{{route('adm.produtos.items.edit', ['produto' => $produto, 'item' => $item])}}" class="text-green-400">
                    {{$item->id}}
                </a></td>
                <td>{{$item->elemento->nome}}</td>

                @php

                    $statusLabel = "Ativo";

                    if( $item->status === 0 ){
                        $statusLabel = "Esgotado";
                    }else if( $item->status === -1 ){
                        $statusLabel = "Oculto";
                    }

                @endphp

                <td>{{$statusLabel}}</td>
                <td>
                    <div style="padding:0.5rem;">
                        <button class="bg-primary text-white rounded p-2 w-44" type="submit" name="item_id" value="{{$item->id}}">Iniciar Esteira</button>
                    </div>
                </td>
            </tr>
        @empty
            <td colspan="3">Nenhum sabor adicionado</td>
        @endforelse
    </tbody>
</table>

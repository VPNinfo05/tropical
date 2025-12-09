@props([
    'nome' => 'Nome do produto', 
    'imagem' => '#', 
    'preco' => '00,00', 
    'produtoID' => 0
    ])

<div {{ $attributes->merge(['class' => 'card h-36'])}}>
    {{-- ID do item no banco de dados --}}
    <a href="{{route('produtos.show',['produto'=> $produtoID]) }}">
        <div class="flex py-3">
            {{-- URL da imagem do produto --}}
            <img src="{{$imagem}}" alt="{{$nome}}" class="w-16 h-16">

            <div class="flex flex-col px-4 w-full">
                {{--  Nome do produto --}}
                <h1 class="text-sm">{{$nome}}</h1>
                {{--  Descrição do produto dentro da tag (Como slot) --}}
                <P class="text-xs mt-2">{{$slot}}</P>
                {{--  Preço do produto --}}
                <span class="mt-auto ml-auto text-secondary text-sm">R$ {{$preco}}</span>
            </div>
        </div>
    </a>
</div>

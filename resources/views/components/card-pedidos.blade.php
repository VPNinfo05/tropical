@props(['id' => '0', 'numero' => '0', 'status' => 'Indefinido'])

<div {{ $attributes->merge(['class' => 'card p-2'])}}>
    {{-- ID do item no banco de dados --}}
    
    <div class="flex">
        {{-- URL da imagem do produto --}}
        <img src="{{$imagem}}" alt="" class="w-14 h-14">

        <div class="flex flex-col ml-5 w-full">
            <div class="flex">
                {{--  Nome do produto --}}
                <h1 class="text-sm font-bold">{{$nome}}</h1>
                <button class="material-icons-outlined mdc-icon-button text-red-600 ml-auto h-auto w-auto p-0" aria-label="Excluir">delete</button>

            </div>
            <div class="flex items-center">
                {{--  Descrição do produto dentro da tag (Como slot) --}}
                <P class="text-xs mt-1 w-2/3">{{$slot}}</P>
                {{--  Preço do produto --}}
                <span class="ml-auto mt-2  text-secondary text-sm font-bold">R$ {{$preco}}</span>

            </div>
        </div>
    </div>

</div>
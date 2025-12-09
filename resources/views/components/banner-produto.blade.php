@props(['nome' => 'Nome', 'preco' => '00,00', 'imagem' => '#'])

<div class="flex px-4 items-center ">
    {{-- URL da imagem do produto --}}
    <img src="{{$imagem}}" alt="imagem do produto" class="w-30 h-30">
    <div class="flex flex-col justify-content-start ml-1 w-full">
        <div class="flex items-center">
            {{--  Nome do produto --}}
            <span>{{$nome}}</span> 
            <div class="ml-auto">
                <div class="flex flex-col">
                    <span class="text-gray-300 text-sm">Unidade</span>
                    {{--  Preço do produto --}}
                    <span class="text-secondary text-sm">R$ {{$preco}}</span>
                </div>
           </div>
        </div>
        {{--  Descrição do produto dentro da tag (Como slot) --}}
        <span class="mt-2 text-xs font-roboto">{{$slot}}</span>
    </div>
</div>
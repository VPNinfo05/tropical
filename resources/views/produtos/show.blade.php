@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" titulo="{{$produto->nome}}" route="{{route('cardapio')}}">
    </x-barra-superior>

    
    <div id="banner-produto" class="flex px-4 py-2 items-center flex-shrink-0 flex-grow-0">
        <img src="{{$produto->getImagemPath()}}" alt="imagem do produto" class="w-20 h-20 md:w-24 md:h-24 rounded">
        <div class="flex flex-col justify-content-start ml-4 w-full">
            <h1 class="text-xl  text-gray-600 font-bold tracking-wide">{{$produto->nome}}</h1> 
            <span class="mt-1 text-xs text-gray-500">{{$produto->descricao}}</span>
        </div>
        <div class="flex flex-col text-right flex-shrink-0 ml-2">
            <span class="text-gray-300 text-sm leading-none">Unidade</span>
            <span class="text-secondary text-sm leading-none font-bold">R$ @brl($produto->preco) </span>
        </div>
    </div>
    
    @if (count($produto->items) == 0)
        <div class="flex flex-col flex-grow overflow-y-auto bg-gray-200 px-4 pb-5 h-full"> 
            <v-card-item
                :item="{'id': {{$produto->id}}, 'nome': 'Quantidade', 'status': {{$produto->status}} }" 
                :old-quantidade="{{Cart::get($produto->id)->quantity?? 0 }}"
            ></v-card-item>
        </div>
    @else
        <v-list-items 
            :opcoes='@json($produto->items)' 
            @if(Cart::get($produto->id))
                :old-produto='@json(Cart::get($produto->id)->attributes->items)'
            @endif
        ></v-list-items>
    @endif
    
    <input type="hidden" id="item.id" name="item[id]" value="{{$produto->id}}">
    <input type="hidden" id="item.nome" name="item[nome]" value="{{$produto->nome}}">
    <input type="hidden" id="item.preco" name="item[preco]" value="{{$produto->preco}}">
    <input type="hidden" id="item.tipo" name="item[tipo]" value="{{count($produto->items) == 0? 'unico' : 'multiplo'}}">
        
    <x-barra-inferior>
        <x-botao-carrinho/>
        <v-button-add-items-cart 
            :produto-inicial='@json($produto)'
            :route-add="'{{route('cart.items.store')}}'"
            :route-redirect="'{{route('cardapio')}}'"
        ></v-button-add-items-cart>
        <v-badge-subtotal 
            :preco="{{$produto->preco}}"
            @if (Cart::get($produto->id))   
                :old-subtotal="{{Cart::get($produto->id)->getPriceSum()}}"
            @endif
        ></v-badge-subtotal>
    </x-barra-inferior>

@endsection

@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" titulo="Resumo" route="{{route('cardapio')}}">
    </x-barra-superior>

    <div class="flex flex-col overflow-y-scroll bg-gray-200 p-4 flex-grow">
        @forelse (Cart::getContent() as $row)

            <v-card href="{{route('produtos.show', ['produto' => $row->id])}}" class="mb-4" v-cloak>
                <div class="flex items-center">
        
                    {{-- IMAGEM DO PRODUTO --}}
                    <img src="{{$row->model->getImagemPath()?? ''}}" alt="{{$row->descricao}}" class="w-14 h-14 ml-2 mt-1 rounded">
                    <div class="flex flex-col">
                        {{-- NOME DO PRODUTO --}}
                        <v-card-title class="pb-1 pt-2">
                            {{$row->name}}
                        </v-card-title>
                        {{-- LISTA DE ITEMS E QUANTIDADES --}}
                        <v-card-text class="pr-0">
                            @if(empty($row->attributes['items']))
                                Quantidade <span class="text-red-600"> x {{ $row->quantity }}</span>
                            @else
                                @foreach ($row->attributes['items'] as $item)
                                    {{ $item['nome'] }}
                                    <span class="text-red-600"> x {{ $item['quantidade'] }}</span>
                                    @if (!$loop->last)
                                        |
                                    @endif
                                @endforeach
                            @endif
                        </v-card-text>
                    </div>
                    {{-- BOTAO DE DELETAR --}}
                    <form action="{{route('cart.items.destroy', ['item' => $row->id])}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <v-btn
                            elevation="2"
                            type="submit"
                            icon
                            class="text-red-600 mb-auto z-30"
                        >
                            <v-icon>mdi-delete</v-icon>
                            
                        </v-btn>
                    </form>
                </div>
                <v-divider></v-divider>
                {{-- TOTAL DO PRODUTO --}}
                <v-card-subtitle class="p-2">
                    <p class="text-right text-secondary font-bold">R$ @brl($row->getPriceSum())</p>
                </v-card-subtitle>
            </v-card>
        @empty
            <div class="flex flex-col flex-grow-0 m-auto text-gray-400">
                <i class="material-icons-outlined text-4xl text-center">remove_shopping_cart</i>
                <p class="m-auto  leading-loose">CARRINHO VAZIO</p>
            </div>
        @endforelse 
    </div>

    <form id="pedido-carrinho" action="{{route("cart.store")}}" method="POST" class="border-gray-200 border-t border-b m-0 p-2">
        @csrf
        <input type="text" name="observacoes" placeholder="Adicionar observação" value="{{Request::session()->get('observacoes')?? ''}}" class="h-8 w-full px-4 border border-solid border-gray-200 rounded-full placeholder-gray-300 text-gray-400">
    </form>


    <v-total-carrinho 
        :subtotal="'{{number_format(Cart::getSubtotal(), 2, ',', '.')}}'"
        :desconto="'{{optional(Cart::getCondition('GrupoDeposito'))->getValue()}}'"
        :calculo-desconto="'{{number_format(optional(Cart::getCondition('GrupoDeposito'))->getCalculatedValue(Cart::getSubtotal()), 2, ',', '.')}}'"
        @if(Cart::getContent()->isEmpty())
            :frete="'0,00'"
            :total="'0,00'"
        @else
            :frete="'{{number_format(optional(Cart::getCondition('Frete'))->getValue(), 2, ',', '.')}}'"
            :total="'{{number_format(Cart::getTotal(), 2, ',', '.')}}'"
        @endif
    ></v-total-carrinho>

    <x-barra-inferior>
        <v-btn 
            plain 
            dark 
            block 
            v-cloak 
            class="h-full text-white"
            onclick="checaCart({{Cart::getTotalQuantity()}}, {{Cart::getSubtotal()}}, {{$valorMinimo}})"
            type="button"
        >
            Entrega
        </v-btn>
    </x-barra-inferior>    

@endsection    

@push('scripts')
    <script>
        function checaCart(quantidade, subtotal, minimo = 0){
            if(quantidade <= 0){
                return alert('O carrinho está vazio!')
            }
            else if(subtotal < minimo ){
                return alert(`O total de produtos está abaixo do valor mínimo (R$: ${minimo.toFixed(2)})`)
            }
            else{
                document.getElementById("pedido-carrinho").submit();
            }
        }
    </script>
@endpush
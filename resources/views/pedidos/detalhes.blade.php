@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" titulo="Detalhes Pedido #{{$pedido->id}}" route="{{route('pedidos.show', ['pedido' => $pedido])}}">
    </x-barra-superior>

    <div class="p-4 flex flex-col flex-grow overflow-y-auto bg-gray-200">
        @foreach ($produtos as $produto)
            <v-card class="flex flex-col flex-grow-0 mb-4">
                <div class="flex items-center">
                    <img src="{{$produto->getImagemPath()}}" alt="{{$produto->descricao}}" class="w-14 h-14 ml-2 mt-1 rounded">
                    <div class="flex-grow">
                        <v-card-title class="pb-1">
                            {{$produto->nome}}
                        </v-card-title>
                        <v-card-text>
                            @foreach ($produto->pedidoitems as $pedidoitem)
                                @if ($pedidoitem->item_id == null)
                                    Quantidade <span class="text-red-600"> x {{ number_format($pedidoitem->quantidade, 0) }}</span>
                                @else
                                    {{$pedidoitem->item->elemento->nome}} <span class="text-red-600"> x {{ number_format($pedidoitem->quantidade, 0) }}</span>
                                    @if (!$loop->last)
                                        |
                                    @endif
                                @endif
                            @endforeach
                        </v-card-text>
                    </div>
                </div>
                <v-divider></v-divider>
                <v-card-subtitle class="p-2">
                    <p class="text-right text-secondary font-bold">R$ @brl($produto->pedidoitems->sum('total') ) </p>
                </v-card-subtitle>
            </v-card>
        @endforeach

        <hr class="bg-secondary">

        <div class="bottom-bar-shadow px-4 py-2 bg-white">
            <div>
                <h1 class="text-gray-600 tracking-wider font-bold">Observações:</h1>
                <div class="h-24 overflow-y-scroll border border-solid border-gray-400 rounded p-2">
                    <p class="text-gray-500">{{$pedido->observacoes?? 'Nenhuma observação.'}}</p>
                </div>
            </div>

        </div>

        {{-- Botão cancelar --}}

        @if ($pedido->status == 'confirmar' || $pedido->status == 'recebido')

        <hr class="bg-secondary">

        <div class="bottom-bar-shadow mt-4 p-4 flex flex-shrink-0 flex-grow-0 bg-white border border-solid border-red-500">
            <i class="text-red-500 material-icons-outlined">
                delete
            </i>
            <div class="flex flex-col flex-grow ml-3 items-start">
                <p class="text-2xl text-red-500 leading-none">Cancelar</p>

                <div class="flex flex-col w-full mt-3">
                    <div class="text-left text-gray-600">
                        Se quiser cancelar o pedido, clique aqui:
                    </div>
                    <div class="mt-4 gap-4">
                        <form action="{{ route('pedidos.cancelar', ['pedido' => $pedido->id]) }}" method="POST" onsubmit="confirmCancelar()">
                            @csrf
                            <v-btn class="mt-auto flex-grow-0 flex-shrink-0 text-white bg-red-400 rounded-none h-14 bottom-bar-shadow" block
                                type="submit">
                                Cancelar
                            </v-btn>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <hr class="bg-secondary">

    @endif

    {{-- Botão cancelar | Final --}}
    </div>
    <div>
        <v-btn class="mt-auto flex-grow-0 flex-shrink-0 text-white bg-primary rounded-none h-14 bottom-bar-shadow" block
            type="a" href="{{ route('pedidos.show', ["pedido" => $pedido->id]) }}">
            Voltar
        </v-btn>
    </div>


@endsection
@push('scripts')
    <script>
        function confirmCancelar() {
            var resposta = confirm('Deseja cancelar o pedido?');
            if (resposta == true) {
                return true;
            } else {
                event.preventDefault()
                return false;
            }
        }

    </script>
@endpush

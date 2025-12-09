@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" route="{{ route('pedidos.index') }}" titulo="Pedido #{{ $pedido->id }}">
    </x-barra-superior>

    <div class="w-full px-4 py-2">
        <p class="text-right text-xs italic text-gray-500">{{ date('d/m/Y', strtotime($pedido->data_pedido)) }} ás
            {{ date('H:i', strtotime($pedido->data_pedido)) }}</p>
    </div>

    <div class="flex flex-col flex-grow overflow-y-auto">

        {{-- Mensagem de sucesso quando o pedido for finalizado --}}
        @if (session('sucesso'))
            <div class="p-4 mx-auto text-center flex-shrink-0 flex-grow-0">
                <p class="text-xl font-bold text-gray-600">
                    Pedido #{{ $pedido->id }} realizado com sucesso!
                </p>
                <a href="{{ route('cardapio') }}" class="text-secondary flex items-center justify-center">
                    <i class="material-icons-outlined ml-2">arrow_back</i>
                    Voltar para o cárdapio.
                </a>
            </div>
        @endif

        @if (Session::has('error'))
            <v-alert class="bg-red-500" border="bottom" dark dismissible v-cloak>
                {{ Session::get('error') }}
            </v-alert>
        @endif

        {{-- Resumo do pedido --}}
        <div class="flex flex-shrink-0 flex-grow-0 p-4">
            <i class="text-primary material-icons-outlined pr-3">
                list_alt
            </i>
            <div class="flex flex-col">
                <div class="flex items-center w-full flex-grow-0">
                    <p class="text-2xl text-primary leading-none">Resumo</p>
                    <a href="{{ route('pedidos.detalhes', ['pedido' => $pedido]) }}"
                        class="flex flex-grow-0 items-center ml-auto text-secondary hover:text-primary text-xl">
                        detalhes
                        <i class="material-icons-outlined text-xl">arrow_forward </i>
                    </a>
                </div>
                <div class="flex flex-col w-full">
                    <div class="flex mt-2">
                        <p class="text-gray-600">Produtos</p>
                        <p class="ml-auto text-gray-500">{{ $pedido->pedidoitems->sum('quantidade') }} unidades</p>
                    </div>

                    <div class="flex mt-2">
                        <p class="text-gray-600">Subtotal</p>
                        <p class="ml-auto text-gray-500">R$ @brl($pedido->subtotal)</p>
                    </div>

                    <div class="flex mt-2">
                        <p class="text-gray-600">desconto</p>
                        <p class="ml-auto text-red-600">( — ) R$ @brl($pedido->desconto)</p>
                    </div>

                    <div class="flex mt-2">
                        <p class="text-gray-600">Taxa de Entrega</p>
                        <p class="ml-auto text-gray-500">R$ @brl($pedido->frete)</p>
                    </div>

                    <div class="flex mt-2 text-xl text-primary font-bold">
                        <p>Total</p>
                        <p class="ml-auto">R$ @brl($pedido->total) </p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="bg-secondary">

        {{-- Resumo da entrega --}}
        <div class="flex flex-shrink-0 flex-grow-0 p-4">
            <i class=" text-primary material-icons-outlined pr-3">
                place
            </i>
            <div class="flex flex-col w-full">
                <div class="flex items-start">
                    <p class="text-2xl text-primary leading-none">Entrega</p>
                    @if ($pedido->data_prev_entrega)
                        <p class="ml-auto text-xs text-right text-gray-500 italic tracking-wider">
                            previsão de entrega em {{ date('d/m/Y', strtotime($pedido->data_prev_entrega)) }}
                        </p>
                    @endif
                </div>
                <div class="flex flex-col text-gray-600 mt-3">
                    <p>{{ $pedido->endereco->logradouro }}</p>
                    <p>{{ $pedido->endereco->numero }}</p>
                    <p>{{ $pedido->endereco->bairro }}, {{ $pedido->endereco->cidade }} - {{ $pedido->endereco->cep }}
                    </p>
                </div>
            </div>
        </div>

        <hr class="bg-secondary">

        {{-- Resumo do pagamento --}}
        <div class="flex flex-shrink-0 flex-grow-0 p-4">
            <i class="text-primary material-icons-outlined">
                monetization_on
            </i>
            <div class="flex flex-col flex-grow ml-3 items-start">
                <p class="text-2xl text-primary leading-none">Pagamento</p>

                <div class="flex flex-col w-full mt-3">
                    <div class="text-left text-gray-600">
                        Forma de pagamento selecionada:
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-7 mt-4 gap-4">
                        @foreach ($pedido->pagamentos as $pagamento)
                            <v-botao-tipo-pagamento class="mb-3" :nome="'{{ $pagamento->tipoPagamento->nome }}'"
                                :readonly="true"></v-botao-tipo-pagamento>

                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div>
        <v-btn class="mt-auto flex-grow-0 flex-shrink-0 text-white bg-primary rounded-none h-14 bottom-bar-shadow" block
            type="a" href="{{ route('pedidos.index') }}">
            Voltar
        </v-btn>
    </div>

@endsection

@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="voltar" titulo="Pagamento">
    </x-barra-superior>

    <div class="flex flex-col  overflow-y-scroll">
        {{-- Resumo do pedido --}}
        <div class="flex p-4 flex-shrink-0 flex-grow-0">
            <i class="pr-3 pl-0  text-primary material-icons-outlined">
                list_alt
            </i>
            <div class="flex flex-col w-full">
                <p class="text-2xl text-primary w-full leading-none">Resumo</p>
                <div class="flex flex-col">
                    <div class="flex mt-2">
                        <p class="text-gray-600">Produtos</p>
                        <p class="ml-auto text-gray-500">{{ Cart::getTotalQuantity() }} unidades</p>
                    </div>

                    <div class="flex mt-2">
                        <p class="text-gray-600">Subtotal</p>
                        <p class="ml-auto text-gray-500">R$ {{ number_format(Cart::getSubTotal(), 2, ',', '.') }}</p>
                    </div>

                    <div class="flex mt-2">
                        <p class="text-gray-600">desconto</p>
                        <p class="ml-auto text-red-600">( — )
                            R$ {{ number_format(optional(Cart::getCondition('GrupoDeposito'))->getCalculatedValue(Cart::getSubtotal()), 2, ',', '.') }}
                        </p>
                    </div>

                    <div class="flex mt-2">
                        <p class="text-gray-600">Taxa de Entrega:</p>
                        <p class="ml-auto text-gray-500">
                            R$ {{ number_format((float) Cart::getCondition('Frete')->getValue(), 2, ',', '.') }}</p>
                    </div>

                    <div class="flex mt-2 text-xl text-primary font-bold">
                        <p>Total</p>
                        <p class="ml-auto">R$ {{ number_format(Cart::getTotal(), 2, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="bg-gray-200">

        {{-- Resumo da entrega --}}
        <div class="flex p-4 flex-shrink-0 flex-grow-0">
            <i class="pr-3  text-primary material-icons-outlined">
                place
            </i>
            <div class="flex flex-col w-full">
                <div class="flex items-start">
                    {{-- <p class="text-2xl text-primary leading-none">Entrega</p>
                    <p class="ml-auto text-right text-xs text-gray-500 italic tracking-wider">previsão de entrega em
                        {{ date('d/m', strtotime($data_prev_entrega)) }}</p> --}}
                </div>
                <div class="flex flex-col mt-3 text-gray-600">
                    <p>{{ $endereco->logradouro }}</p>
                    <p>{{ $endereco->numero }}</p>
                    <p>{{ $endereco->bairro }}, {{ $endereco->cidade }} - {{ $endereco->cep }}</p>
                </div>
            </div>
        </div>

        <hr class="bg-secondary">

        {{-- Tipo de Pagamento --}}
        <div class="flex p-4 flex-shrink-0 flex-grow-0">
            <i class="pr-3 text-primary material-icons-outlined">
                monetization_on
            </i>
            <div class="flex flex-col w-full">
                <p class="text-2xl text-primary leading-none">Pagamento</p>
                <form id="meiosPagamento" method="POST" action="{{ route('pedidos.store') }}"
                    class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 mt-4 gap-4" onsubmit="confirmaFinalizacao()">
                    @csrf
                    @foreach ($tipospagamento as $pagamento)
                        <v-botao-tipo-pagamento :nome="'{{ $pagamento->nome }}'" :pagamento-id="{{ $pagamento->id }}">
                        </v-botao-tipo-pagamento>
                    @endforeach
                </form>
            </div>
        </div>
    </div>

    <x-barra-inferior>
        <v-btn type="submit" form="meiosPagamento" plain dark block v-cloak class=" text-white">
            Finalizar
        </v-btn>
    </x-barra-inferior>

@endsection

@push('scripts')
    <script>
        function confirmaFinalizacao() {
            var checkboxs = document.querySelectorAll('input[name="tipo_pagamento[]"]:checked')
            if (checkboxs.length == 0) {
                alert('É necessário escolher pelo menos um meio de pagamento.')
                event.preventDefault();
                return false;
            }
            var resposta = confirm('Não será possível cancelar o pedido após ser confirmado. Continuar?');
            if (resposta == true) {
                return true;
            } else {
                event.preventDefault();
                return false;
            }
        }

    </script>
@endpush

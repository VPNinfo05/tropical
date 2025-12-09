@extends('layouts.app')

@section('content')

    <x-mdc-drawer />
    <x-barra-superior navegacao="menu" titulo="Cárdapio">
        <share-button home-url="{{ route('cardapio') }}"></share-button>
        <search-cardapio csrf="{{ csrf_token() }}" search-url="{{ route('search_produto') }}"></search-cardapio>
    </x-barra-superior>

    {{-- Banner do cárdapio --}}
    <div id="banner-cardapio" class="flex flex-shrink-0 items-center px-4 py-2">

        <img src="{{ URL::asset('images/logo.png') }}" alt="logo" class="w-20 h-20 md:w-24 md:h-24">
        <h1 class="text-2xl  text-gray-600 font-bold ml-4 tracking-wide flex-grow">Sorveteria Tropical</h1>
        <div class="flex flex-col ml-4 flex-shrink-0">

            <a href="#" class="ml-auto">
                @auth
                    @if (Auth::user()->has_endereco_ativo())
                        <i class="material-icons-outlined text-gray-300 text-xl">contact_support</i>
                    @endif
                @endauth
            </a>

            <div class="ml-auto mt-auto flex flex-col text-right flex-grow-0">
                @auth
                    @if (Auth::user()->has_endereco_ativo())
                        <span class=" text-gray-300 text-sm leading-none">Pedido mínimo</span>
                        <p class=" text-secondary text-sm leading-none font-bold">
                            R$ @brl( Request::session()->get('valor_minimo'))
                        </p>
                    @endif
                @endauth
            </div>

        </div>
    </div>

    <v-divider></v-divider>

    <v-tabs center-active show-arrows class="text-primary shadow-md z-20" v-cloak>

        @foreach ($categorias as $categoria)
            <v-tab>
                <a href="#a{{ $categoria->id }}">{{ $categoria->nome }}</a>
            </v-tab>
        @endforeach

        @if ($outros->isNotEmpty())
            <v-tab>
                <a href="#outros">Outros</a>
            </v-tab>
        @endif

    </v-tabs>

    <div class="gap-4 flex flex-col overflow-y-scroll bg-gray-200 p-4 pt-0">

        {{-- Cards de categorias --}}
        @foreach ($categorias as $categoria)

            <v-subheader id="a{{ $categoria->id }}"
                class="pt-4 pb-2 pl-0 text-sm text-gray-500 flex-shrink-0 tracking-wider" v-cloak>
                {{ $categoria->nome }}
            </v-subheader>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($categoria->produtos as $produto)
                    <v-card v-cloak class="flex flex-col flex-grow-0"
                        href="{{ route('produtos.show', ['produto' => $produto]) }}">
                        <div class="flex items-start p-2">
                            <v-img contain height="56" width="56" src="{{ $produto->getImagemPath() }}"
                                alt="{{ $produto->descricao }}" class="mr-2 flex-grow-0 rounded"></v-img>
                            <div class="flex-grow">
                                <v-card-title v-cloak class="p-0 text-base">
                                    {{ $produto->nome }}
                                </v-card-title>
                                <v-card-text v-cloak class="mt-1 p-0 text-xs">
                                    {{ $produto->descricao }}
                                </v-card-text>
                            </div>
                        </div>
                        <v-divider></v-divider>
                        <v-card-subtitle v-cloak class="p-1">
                            <p class="text-right text-secondary font-bold">R$ @brl($produto->preco) </p>
                        </v-card-subtitle>
                    </v-card>
                @endforeach
            </div>


        @endforeach

        {{-- Cards de outras ofertas --}}
        @if ($outros->isNotEmpty())
            <v-subheader id="outros" class="pt-4 pb-2 pl-0 text-sm text-gray-500 flex-shrink-0 tracking-wider" v-cloak>
                Outros
            </v-subheader>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($outros as $outro)
                    <v-card v-cloak class="flex flex-col flex-grow-0"
                        href="{{ route('produtos.show', ['produto' => $outro]) }}">
                        <div class="flex items-start p-2">
                            <v-img contain height="56" width="56" src="{{ $outro->getImagemPath() }}"
                                alt="{{ $outro->descricao }}" class="mr-2 flex-grow-0 rounded"></v-img>
                            <div class="flex-grow">
                                <v-card-title v-cloak class="p-0 text-base">
                                    {{ $outro->nome }}
                                </v-card-title>
                                <v-card-text v-cloak class="mt-1 p-0 text-xs">
                                    {{ $outro->descricao }}
                                </v-card-text>
                            </div>
                        </div>
                        <v-divider></v-divider>
                        <v-card-subtitle v-cloak class="p-1">
                            <p class="text-right text-secondary font-bold">R$ @brl($outro->preco) </p>
                        </v-card-subtitle>
                    </v-card>
                @endforeach
            </div>
        @endif

    </div>

    <x-barra-inferior>
        <x-botao-carrinho />
        <v-btn href="{{ route('cart.index') }}" plain dark block v-cloak class="h-full text-white">
            Ver meu pedido
        </v-btn>

        <x-badge-total />
    </x-barra-inferior>

@endsection

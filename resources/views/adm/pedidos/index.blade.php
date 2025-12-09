@extends('layouts.adm')

@section('content')

    <div class="p-3">

        <v-card class="mb-5 p-4" v-cloak outlined>
            <form action="{{ route('adm.pedidos.index') }}" method="GET" class="flex flex-col flex-grow p-2">
                @csrf
                {{-- Inputs --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-2">
                    <x-adm-input type="date" label="Data do pedido" id="search.data" name="search[data_inicio]"
                        value="{{ Request::input('search.data') }}" placeholder="DD/MM/AAAA" />
                    <x-adm-input type="date" label="Data Final" id="search.data" name="search[data_final]"
                        value="{{ Request::input('search.data') }}" placeholder="DD/MM/AAAA" />
                    <x-adm-input label="Pesquisa" id="search.nome" name="search[nome]"
                        value="{{ Request::input('search.nome') }}" placeholder="Nome, E-mail, Celular" />
                    <x-adm-input label="Código Pedido" id="search.pedido" name="search[pedido]"
                        value="{{ Request::input('search.pedido') }}" placeholder="Somente número" />
                    <input type="hidden" name="tab" id="input-tab" value="{{ Request::input('tab') ?? 0 }}">
                </div>
                {{-- Botões --}}
                <div class="flex items-stretch mt-4">
                    <v-btn class="bg-primary w-44 mr-4" type="submit" dark>Consultar</v-btn>
                </div>
            </form>
        </v-card>


        <v-tabs center-active grow value="{{ $tab_active_id }}" v-model="tab" v-cloak>

            <v-tabs-slider class="bg-primary"></v-tabs-slider>

            @foreach ($tabs as $tab)
                @php
                    $qtde = $tab['clientes']->count();
                @endphp
                <v-tab :key="{{ $tab['filters']['tab_id'] }}" onclick="addTabParameter({{ $tab['filters']['tab_id'] }})">

                    <v-icon class="text-primary" left small>
                        @if ($qtde > 9)
                            filter_9_plus
                        @elseif( $qtde == 0 )

                        @else
                            {{ 'filter_' . $qtde }}
                        @endif
                    </v-icon>
                    {{ $tab['filters']['nome'] }}

                </v-tab>
            @endforeach

        </v-tabs>



        <v-tabs-items v-model="tab" v-cloak>

            @foreach ($tabs as $tab)
                <v-tab-item :key="{{ $tab['filters']['tab_id'] }}" v-cloak outlined eager>
                    <x-adm-table-pedidos :clientes="$tab['clientes']" />

                </v-tab-item>
            @endforeach

        </v-tabs-items>


    </div>

    @push('scripts')
        <script>
            window.setInterval(function() {
                location.reload()
            }, 180000);

            function addTabParameter(tab_id){
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tab_id);
                window.history.replaceState(null, null, url);
                document.getElementById('input-tab').value = tab_id
            }

        </script>
    @endpush

@endsection

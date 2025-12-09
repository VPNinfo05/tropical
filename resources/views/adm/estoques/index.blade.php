@extends('layouts.adm')

@section('content')

    <x-adm-alerts />

    <div class="p-3">

          <v-card class="mb-5 p-4" v-cloak outlined>
            <form action="{{route('adm.estoques.store')}}" method="POST" class="flex flex-col flex-grow p-2">

                @csrf

                <div class="flex items-stretch m-4">

                    <div style="
                            min-width: 300px;
                        ">
                        <x-adm-select-array label="Sabor" id="elemento_id" name="elemento_id" required>

                            @foreach ($elementos as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nome }}
                                </option>
                            @endforeach

                        </x-adm-select-array>
                    </div>

                    <div style="
                            min-width: 300px;
                            margin-left: 1rem;
                        ">
                        <x-adm-select-array label="Produto" id="produto_id" name="produto_id" required>

                            @foreach ($produtos as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nome }}
                                </option>
                            @endforeach

                        </x-adm-select-array>
                    </div>

                    <div style="
                            min-width: 300px;
                            margin-left: 1rem;
                        ">
                        <x-adm-select-array label="Esteira" id="estoque_esteira_id" name="estoque_esteira_id" required>

                            @foreach ($estoqueesteiras as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nome }}
                                </option>
                            @endforeach

                        </x-adm-select-array>
                    </div>

                </div>

                <div class="flex items-stretch ">
                    <div
                            style="
                                display: flex;
                                flex-direction: row;
                                flex-wrap: nowrap;
                                align-content: center;
                                justify-content: center;
                                align-items: center;
                                padding-top: 1rem;
                                margin-left: 1rem;
                            "
                        >
                            <v-btn class="text-primary border-primary w-44" type="submit"
                                outlined>Iniciar Esteira</v-btn>
                    </div>
                </div>

            </form>
        </v-card>


        <p class="my-5 text-gray-600 text-3x1 font-bold roboto">
            Esteira em Andamento
        </p>

        <div class="grid grid-cols-6 gap-2 rounded ">

            @foreach ($estoqueperiodos as $estoqueperiodo)
                <a href="{{route("adm.estoques.edit", ["estoqueperiodo" => $estoqueperiodo->id ])}}" >
                    <div class="bg-white border-b-4 border-primary py-2 rounded-t-lg">
                        <p class="text-center text-3xl text-primary pt-2">{{ $estoqueperiodo->logs()->count() }}</p>
                        <p class="text-center text-xs text-primary">{{ $estoqueperiodo->nome }}</p>
                    </div>
                </a>
            @endforeach

        </div>

        <p class="my-5 text-gray-600 text-3x1 font-bold roboto">
            Últimos Logs
        </p>

        <x-adm-table-estoque-logs :logs="$logs" ></x-adm-table-estoque-logs>

    </div>
@endsection

@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" titulo="Entrega" route="{{route('cart.index')}}">
    </x-barra-superior>

    <div class="p-4 bg-gray-200">

        @if(Session::has('error'))
            <v-alert class="bg-red-500" border="bottom" dark dismissible v-cloak>
                {{Session::get('error')}}
            </v-alert>
        @endif

        <v-btn
            class="bg-primary text-white pl-2"
            href="{{route('endereco.create', ['cart' => 'entrega'])}}"
            v-cloak
        >
            <v-icon
                right
                dark
                class="material-icons mr-2"
            >
                add
            </v-icon>
            Adicionar
        </v-btn>
    </div>

    <div class="flex flex-col px-4 overflow-y-scroll h-full bg-gray-200">
        <form id="enderecos" action="{{route('cart.entrega.store')}}" method="POST">
            @csrf

            <v-radio-group mandatory class="p-0 m-0">

                @foreach ($enderecos  as $endereco)

                    <v-card
                        class="mb-4 overflow-hidden"
                        v-cloak
                    >
                        <div class="flex items-center">
                            @if( $endereco->valor_minimo )
                                <v-radio
                                    class="p-2 flex-grow-0"
                                    color="#017374"
                                    id="endereco-{{$endereco->id}}"
                                    name="endereco"
                                    value="{{$endereco->id}}"
                                ></v-radio>
                            @endif
                            <v-card-text>
                                <h1 class="font-bold text-lg truncate">{{$endereco->nome}}</h1>
                                <p>{{$endereco->logradouro}}, {{$endereco->numero}}.</p>
                                <p>{{$endereco->complemento}}</p>
                                <p>{{$endereco->bairro}}, {{$endereco->cidade}} - {{$endereco->cep}}</p>
                            </v-card-text>
                        </div>
                        <v-card-actions class="px-4 py-2 text-sm">
                            @if( $endereco->valor_minimo )
                                <span> Valor mínimo: R$ @brl($endereco->valor_minimo) </span>
                            @else
                                <span> Cep inválido. Por favor, altere! </span>
                            @endif
                            <v-btn
                                class="text-primary ml-auto mr-3"
                                href="{{route('endereco.edit', ['endereco' => $endereco, 'cart' => 'entrega'])}}"
                                small
                                icon
                            >
                                <v-icon>mdi-pencil</v-icon>
                            </v-btn>
                            <v-btn
                                class="text-red-600"
                                small
                                icon
                                type="submit"
                                form="delete_{{$endereco->id}}"
                            >
                                <v-icon>mdi-delete</v-icon>
                            </v-btn>
                        </v-card-actions>
                    </v-card>

                @endforeach

            </v-radio-group>

        </form>
    </div>

    @foreach ($enderecos as $endereco)
        <form
            id="delete_{{$endereco->id}}"
            action="{{route('endereco.destroy', ['endereco' => $endereco->id])}}"
            method="POST"
            class="hidden"
            onsubmit="confirmDeleteEndereco({{$endereco->id}})"
        >
            @csrf
            @method('DELETE')
        </form>
    @endforeach

    <x-barra-inferior>
        <v-btn type="submit" form="enderecos" plain dark block v-cloak class="h-full text-white">
            Pagamento
        </v-btn>
    </x-barra-inferior>


@endsection

@push('scripts')
    <script>
        function confirmDeleteEndereco(id){
            var resposta = confirm("Deseja deletar o endereço?")
            if(resposta == true){
                return true;
            }else{
                event.preventDefault();
                return false;
            }
        }
    </script>
@endpush

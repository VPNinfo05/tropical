@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" titulo="Meus endereços" route="{{route('users.show')}}">
    </x-barra-superior>


    <div class="bg-gray-200 p-4 overflow-y-hidden h-full flex flex-col">

        @if(session('message'))
            <p class="p-4 bg-primary text-white w-full my-4"> {{ session('message') }}</p>
        @endif

        <v-btn dark class="bg-primary text-white self-start" href="{{route('endereco.create')}}" v-cloak>
            <v-icon left>
                add
            </v-icon>
            Adicionar
        </v-btn>

        <div class="overflow-y-auto h-full mt-4 pb-4">
            @forelse ($enderecos as $endereco)
                <v-card
                    @if (!$loop->first)
                        class="mt-4"
                    @endif
                    v-cloak
                >
                    <v-card-text>
                        <h1 class="font-bold text-lg truncate">{{$endereco->nome}}</h1>
                        <p>{{$endereco->logradouro}}, {{$endereco->numero}}.</p>
                        <p class="truncate">{{$endereco->complemento}}</p>
                        <p>{{$endereco->bairro}}, {{$endereco->cidade}} - {{$endereco->cep}}</p>
                    </v-card-text>
                    <v-card-actions class="px-4 py-2 text-sm">
                        @if( $endereco->valor_minimo )
                            <span> Valor mínimo: R$ @brl($endereco->valor_minimo) </span>
                        @else
                            <span> Cep inválido. </span>
                        @endif
                    <v-btn
                            class="text-primary ml-auto mr-3"
                            href="{{route('endereco.edit', ['endereco' => $endereco])}}"
                            small
                            icon
                        >
                            <v-icon @click="window.location.href='{{route("users.show")}}'">mdi-pencil</v-icon>
                        </v-btn>
                        <v-btn
                            class="text-red-600"
                            small
                            icon
                            type="submit"
                            form="delete_{{$endereco->id}}"
                        >
                            <v-icon @click="window.location.href='{{route("users.show")}}'">mdi-delete</v-icon>
                        </v-btn>
                    </v-card-actions>
                </v-card>

                <form
                    id="delete_{{$endereco->id}}"
                    action="{{route('endereco.destroy', ['endereco' => $endereco])}}"
                    method="POST"
                    onsubmit="return confirmDeleteEndereco({{$endereco->id}})"
                    hidden
                >
                    @csrf
                    @method('DELETE')
                </form>
            @empty

            @endforelse

        </div>

    </div>
@endsection

@push('scripts')
    <script>
        function confirmDeleteEndereco(id){
            var resposta = confirm("Deseja deletar o endereço?")
            if(resposta == true){
                return true;
            }
            event.preventDefault();
            return false;
        }
    </script>
@endpush

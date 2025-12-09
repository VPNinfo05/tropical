@extends('layouts.app')

@section('content')

    <x-mdc-drawer/>

    <x-barra-superior navegacao="menu" titulo="Nossas lojas">
    </x-barra-superior>

    <div class=" bg-white p-4 flex-grow-0 shadow-lg z-10">
        <p class="text-primary text-center w-full">
            Encontre os endereços das nossas lojas e procure a mais próxima para você.
        </p>
    </div>

    <div class="bg-gray-200 flex flex-col flex-grow p-4">

        @foreach ($lojas as $loja)    
            <v-card href="{{route('lojas.show', ['loja' => $loja])}}" class="mb-4">
                <v-card-title>
                    <h1 class="text-primary text-lg font-bold">{{$loja->nome}}</h1>
                    <i class="material-icons-outlined ml-auto text-primary">location_on</i>
                </v-card-title>
                <v-card-text>
                    <p>
                        {{$loja->logradouro}}, {{$loja->numero}}
                    </p>
                    <p>
                        {{$loja->bairro}}, {{$loja->cidade}}, {{$loja->uf}} - {{$loja->cep}}
                    </p>
                </v-card-text>
            </v-card>
        @endforeach
    </div>
    
    
@endsection
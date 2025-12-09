@extends('layouts.app')

@section('content')
        
    <x-barra-superior navegacao="voltar" titulo="Pesquisar produtos">
    </x-barra-superior>
    
    <div class="gap-4 flex flex-col overflow-y-scroll bg-gray-200 p-4">

        {{-- Cards de destaque --}}

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 flex-grow-0"> 
            @forelse ($produtos as $produto)
                <v-card v-cloak class="flex flex-col flex-grow-0" href="{{route('produtos.show', ['produto' => $produto])}}">
                    <div class="flex items-start p-2">
                        <v-img
                            contain
                            height="56"
                            width="56"
                            src="{{$produto->getImagemPath()}}"
                            alt="{{$produto->descricao}}"
                            class="mr-2 flex-grow-0 rounded"
                        ></v-img>
                        <div class="flex-grow">
                            <v-card-title v-cloak class="p-0 text-base">
                                {{$produto->nome}}
                            </v-card-title>
                            <v-card-text v-cloak class="mt-1 p-0 text-xs">
                                {{$produto->descricao}}
                            </v-card-text>
                        </div>
                    </div>
                    <v-divider></v-divider>
                    <v-card-subtitle v-cloak class="p-1">
                        <p class="text-right text-secondary font-bold">R$ {{$produto->preco}}</p>
                    </v-card-subtitle>
                </v-card>     
            @empty   
                <span class="text-xl text-gray-600 m-auto col-span-4">Nenhum produto encontrado.</span>
            @endforelse
        </div>



@endsection
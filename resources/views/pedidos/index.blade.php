@extends('layouts.app')

@section('content')

    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Meus Pedidos">
    </x-barra-superior>

    <div class="p-4 flex flex-col h-full overflow-y-scroll bg-gray-200">
        @forelse ($pedidos as $pedido)
            <v-card href="{{route('pedidos.show', ['pedido' => $pedido->id])}}" class="mb-4 @if($pedido->status == "cancelado") opacity-50 @endif" v-cloak>
                <v-card-title class="flex pb-2">
                    <h1 class="text-gray-600">Pedido: #{{$pedido->id}}</h1>
                    <span class="text-primary text-base ml-auto"></span>
                </v-card-title>
                <v-card-text>
                    <p>{{$pedido->endereco->logradouro}}, {{$pedido->endereco->numero}}</p>
                    <p>{{$pedido->endereco->bairro}}, {{$pedido->endereco->cidade}} - {{$pedido->endereco->cep}}</p>
                    <p class="mt-1 text-primary">Total: R$ @brl($pedido->total) </p>
                </v-card-text>
                <v-divider></v-divider>
                <v-card-subtitle class="flex p-2">
                    <p class="text-primary ml-auto mr-2 font-bold">Status:</p>
                    @if ($pedido->status == "cancelado")
                        <p class="text-red-500"> {{\App\Models\Pedido::STATUS[$pedido->status]}} </p>
                    @else
                        <p class="text-gray-600"> {{\App\Models\Pedido::STATUS[$pedido->status]}} </p>
                    @endif
                </v-card-subtitle>
            </v-card>
        @empty
            <span class="ml-auto">Nenhum pedido.</span>
        @endforelse
    </div>

        
@endsection

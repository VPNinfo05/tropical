@extends('layouts.app')

@section('content')

    <x-mdc-drawer/>

    <x-barra-superior navegacao="route" titulo="{{$loja->nome}}" route="{{route('lojas.index')}}">
    </x-barra-superior>

    <div class=" bg-white p-4 flex-grow-0 shadow-lg z-10 text-primary text-center">
        <p>
            {{$loja->logradouro}}, {{$loja->numero}}
        </p>
        <p>
            {{$loja->bairro}}, {{$loja->cidade}}, {{$loja->uf}} - {{$loja->cep}}
        </p>
    </div>

    <div class="bg-gray-200 flex flex-col flex-grow">
        <iframe
            class="w-full h-full"
            frameborder="0" 
            style="border:0"
            src="https://www.google.com/maps/embed/v1/place?key=AIzaSyA3xZGYDCIX3l1IjsIC4RYGTePh2e0BJOM&q={{preg_replace('/[^0-9]/', '', $loja->cep)}}" 
            allowfullscreen
        ></iframe>
    </div>
    

    
@endsection
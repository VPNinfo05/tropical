
@extends('layouts.app')

@section('content')
<x-mdc-drawer/>
<x-barra-superior navegacao="menu" titulo="Sorveteria Tropical">
    <share-button
        home-url="{{route('cardapio')}}"
    ></share-button>
    <search-cardapio
        csrf="{{ csrf_token() }}"
        search-url="{{route('search_produto')}}"
    ></search-cardapio>
</x-barra-superior>

<div class="px-4 py-2 m-2">
    <div class="my-2">
        <h2 class="font-bold">EXCLUSÃO DOS DADOS</h2>
        <p>
            Quando você desejar informações ou a exclusão dos seus dados pessoais armazenados, por favor envie um email para <span class="font-bold">comercial@sdksistemas.com.br</span> solicitando a exclusão dos seus dados.
        </p>
        <p>
            No e-mail informe seu login e demais informações para identificar seu cadastro. Sua solicitação será processada em até 5 dias úteis.
        </p>

    </div>
</div>
@endsection
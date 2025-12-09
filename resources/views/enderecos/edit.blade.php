@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="voltar" titulo="Atualizar endereço">
    </x-barra-superior>

    <div class="px-5 py-5 overflow-y-scroll">

        <form id="form-endereco"
            action="{{ route('endereco.update', ['endereco' => $endereco, 'cart' => Request::route('cart') ?? '']) }}"
            method="POST">
            @csrf
            @method('PUT')
            @include('enderecos.form')
        </form>

    </div>

    <x-barra-inferior>
        <x-mdc-text-button class="text-white ml-auto mr-auto" id="submitButton">
            Salvar
        </x-mdc-text-button>
    </x-barra-inferior>


@endsection

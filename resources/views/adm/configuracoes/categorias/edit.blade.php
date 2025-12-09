@extends('layouts.adm')

@section('content')

    <div class="p-3">

        <x-adm-alerts />

        <form class="bg-white m-4 py-2" action="{{ route('adm.configuracoes.categorias.update', ["categoria" => $categoria->id]) }}" method="post">
            @csrf
            @method("PUT")
           
            @include('adm.configuracoes.categorias.form')

            <div class="grid gap-4 m-5">
                <div>
                    <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                    <x-adm-button-delete form="formDelete" />
                </div>
            </div>
            
        </form>

        <form id="formDelete" style="display: none;" action="{{route("adm.configuracoes.categorias.destroy", ['categoria' => $categoria->id])}}" method="post">
            @csrf
            @method("DELETE")
        </form>
    </div>
@endsection

@extends('layouts.adm')

@section('content')

    <div class="p-3">

        <x-adm-alerts />

        <form class="bg-white m-4 py-2" action="{{ route('adm.configuracoes.lojas.update', ['loja' => $loja]) }}" method="post">
            @csrf
            @method('PUT')

            @include('adm.configuracoes.lojas.form')
            
            <div class="flex gap-2 m-5">

                <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                
                <a class="bg-secondary text-white rounded p-2 w-44 text-center" href="{{route('adm.configuracoes.lojas.horarios.index', $loja)}}">
                    Definir horários
                </a>
            </div>

        </form>
    </div>
@endsection
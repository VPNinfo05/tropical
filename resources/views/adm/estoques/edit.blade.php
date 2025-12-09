@extends('layouts.adm')

@section('content')

<div class="p-3">

        <x-adm-alerts />

        <form class="bg-white m-4 py-2" action="{{route('adm.estoques.update', ['estoqueperiodo' => $estoqueperiodo->id])}}" method="post" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('adm.estoques.forms.imagem')
            @include('adm.estoques.forms.produto')
            @include('adm.estoques.forms.saboresedit')

            <x-adm-section-diviser>
                Últimos Logs
            </x-adm-section-diviser>

            <x-adm-table-estoque-logs :logs="$logs" ></x-adm-table-estoque-logs>

            @if( $estoqueperiodo->fim == null )
                <div class="grid grid-cols-4 gap-4 m-5">
                    <div>
                        <button class="bg-red-500 text-white rounded p-2 w-44" type="submit">Parar Esteira</button>
                    </div>
                </div>
            @endif

        </form>
</div>
@endsection

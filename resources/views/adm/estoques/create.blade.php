@extends('layouts.adm')

@section('content')

<div class="p-3">

        <x-adm-alerts />

        <form class="bg-white m-4 py-2" action="{{route('adm.estoques.store')}}" method="post" enctype="multipart/form-data">
            @csrf

            <input type="hidden" id="form_produto_id" name="produto_id" value="{{$produto->id}}">
            <input type="hidden" id="form_estoque_esteira_id" name="estoque_esteira_id" value="{{$estoqueesteira->id}}">

            @include('adm.estoques.forms.imagem')
            @include('adm.estoques.forms.produto')
            @include('adm.estoques.forms.sabores')

        </form>
</div>
@endsection

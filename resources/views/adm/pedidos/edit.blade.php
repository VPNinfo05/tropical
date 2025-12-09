@extends('layouts.adm')

@section('content')

<div class="p-3">

        <x-adm-alerts />
        
        <form class="bg-white m-4 py-2" action="{{route('adm.pedidos.update', ['pedido' => $pedido->id])}}" method="post">
            
            @csrf
            @method('PUT')
            
            @include('adm.pedidos.forms.cadastro')
            @include('adm.pedidos.forms.pedido')
            @include('adm.pedidos.forms.items')

            <div class="grid grid-cols-4 gap-4 m-5">
                <div>
                    <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                </div>
            </div>
            
        </form>
</div>
@endsection
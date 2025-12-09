@extends('layouts.adm')

@section('content')

<div class="p-3">

        <x-adm-alerts />

        <form class="bg-white m-4 py-2" action="{{route('adm.clientes.update', ['cliente' => $cliente->id])}}" method="post">

            @csrf
            @method('PUT')

            @include('adm.clientes.forms.cadastro')
            @include('adm.clientes.forms.enderecos')
            @include('adm.clientes.forms.pedidos')


            <div class="grid grid-cols-4 gap-4 m-5">
                <div>
                    <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                </div>
            </div>

        </form>
</div>
@endsection

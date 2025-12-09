@extends('layouts.adm')

@section('content')

<div class="p-3">

    <x-adm-alerts />

    <a href="{{route('adm.estoques.estoqueesteiras.create')}}" class="bg-primary text-white text-center rounded p-2 my-5 w-44" type="button">Novo</a>



        <table class="p-2 w-full text-center bg-white roboto">
            <thead>
                <tr class="bg-secondary text-white">
                    <th>Nome</th>
                    <th>Hostname</th>
                    <th>Local</th>
                    <th>Criado em:</th>
                    <th>Atualizado em:</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($estoqueesteiras as $estoqueesteira)
                    <tr class="h-8">
                        <td class="py-2 text-primary border" scope="row">
                            <a href="{{route('adm.estoques.estoqueesteiras.edit', ['estoqueesteira' => $estoqueesteira->id ] )}}">
                                {{ $estoqueesteira->nome }}
                            </a>
                        </td>
                        <td class="border">{{ $estoqueesteira->hostname }}</td>
                        <td class="border">{{ $estoqueesteira->local }}</td>
                        <td class="border">{{  \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $estoqueesteira->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="border">{{  \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $estoqueesteira->updated_at)->format('d/m/Y H:i') }}</td>

                    </tr>

                @endforeach
            </tbody>
        </table>

        <div class="w-full text-center roboto">
            {{ $estoqueesteiras->links() }}
        </div>



</div>
@endsection

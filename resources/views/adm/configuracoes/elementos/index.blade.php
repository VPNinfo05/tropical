@extends('layouts.adm')

@section('content')

<div class="p-3">
    
    <x-adm-alerts />

    <a href="{{route('adm.configuracoes.sabores.create')}}" class="bg-primary text-white text-center rounded p-2 my-5 w-44" type="button">Novo</a>
    
    

        <table class="p-2 w-full text-center bg-white roboto w-full">
            <thead>
                <tr class="bg-secondary text-white">                    
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Criado em:</th>
                    <th>Atualizado em:</th>                    
                    <th>Status</th>                                        
                </tr>
            </thead>
            <tbody>
                @foreach ($elementos as $elemento)
                    <tr class="h-8">
                        <td class="py-2 text-primary border" scope="row">   
                            <a href="{{route('adm.configuracoes.sabores.edit', ['elemento' => $elemento->id ] )}}">                     
                                {{ $elemento->nome }}
                            </a>
                        </td>
                        <td class="border">{{ $elemento->descricao }}</td>
                        <td class="border">{{  \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $elemento->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="border">{{  \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $elemento->updated_at)->format('d/m/Y H:i') }}</td>
                        <td class="border">{{ $elemento->status == 1 ? 'Ativo' : 'Inativo' }}</td>                                                

                    </tr>

                @endforeach
            </tbody>
        </table>

        <div class="w-full text-center roboto">
            {{ $elementos->links() }}
        </div>

    

</div>
@endsection

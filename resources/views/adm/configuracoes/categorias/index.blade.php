@extends('layouts.adm')

@section('content')

<div class="p-3">
    
    <x-adm-alerts />
    
    <a href="{{route('adm.configuracoes.categorias.create')}}" class="bg-primary text-white text-center rounded p-2 my-5 w-44" type="button">Novo</a>
    
    

        <table class="p-2 w-full text-center bg-white roboto w-full">
            <thead>
                <tr class="bg-secondary text-white">                    
                    <th>Nome</th>
                    <th>Descrição</th>
                    <th>Ordem</th>
                    <th>Criado em:</th>
                    <th>Atualizado em:</th>                                        
                </tr>
            </thead>
            <tbody>
                @foreach ($categorias as $categoria)
                    <tr class="h-8">
                        <td class="py-2 text-primary border" scope="row">
                            <a href="{{ route('adm.configuracoes.categorias.edit', ['categoria' => $categoria->id]) }}">
                                {{ $categoria->nome }}
                            </a>
                        </td>
                        <td class="border">{{ $categoria->descricao?? 'N/A' }}</td>
                        <td class="border">{{ $categoria->ordem }}</td>
                        <td class="border">{{  \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $categoria->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="border">{{  \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $categoria->updated_at)->format('d/m/Y H:i') }}</td>                                                             

                    </tr>

                @endforeach
            </tbody>
        </table>

        <div class="w-full text-center roboto">
            {{ $categorias->links() }}
        </div>

    

</div>
@endsection

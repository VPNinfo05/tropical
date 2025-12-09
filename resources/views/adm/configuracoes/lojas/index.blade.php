@extends('layouts.adm')

@section('content')

<div class="p-3">
    
    <x-adm-alerts />

    <a href="{{route('adm.configuracoes.lojas.create')}}" class="bg-primary text-white text-center rounded p-2 my-5 w-44" type="button">Novo</a>
    
    
    <table class="p-2 w-full text-center bg-white roboto">
        <thead>
            <tr class="bg-secondary text-white">                    
                <th>Nome</th>
                <th>Endereço</th>
                <th>Cep</th>                    
                <th>H. ínicio</th>                                        
                <th>H. final</th>                                        
                <th>Saída de entrega?</th>                                        
            </tr>
        </thead>
        <tbody>
            @forelse ($lojas as $loja)
                <tr class="h-8">
                    <td class="py-2 text-primary border" scope="row">   
                        <a href="{{route('adm.configuracoes.lojas.edit', ['loja' => $loja->id ] )}}">                     
                            {{ $loja->nome }}
                        </a>
                    </td>
                    <td class="border">{{ $loja->logradouro }}</td>
                    <td class="border">{{ $loja->cep }}</td>
                    <td class="border">{{ $loja->horario_inicio }}</td>
                    <td class="border">{{ $loja->horario_final }}</td>
                    <td class="border">{{ $loja->e_saida_entrega? 'Sim' : 'Não' }}</td>                                                

                </tr>
            @empty
                <tr>
                    <td colspan="5" rowspan="10" class="text-center align-middle"> Nenhuma loja encontrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="w-full text-center roboto">
        {{ $lojas->links() }}
    </div>
    

</div>
@endsection

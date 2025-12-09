@extends('layouts.adm')

@section('content')

<div class="p-3">
    
    <x-adm-alerts />

    <a href="{{route('adm.configuracoes.rotas.create')}}" class="bg-primary text-white text-center rounded p-2 my-5 w-44" type="button">Novo</a>
    
    
    <table class="p-2 w-full text-center bg-white roboto">
        <thead>
            <tr class="bg-secondary text-white">                    
                <th class="w-12">ID</th>

                <th class="text-left w-28 px-2">Km. Inicial</th>
                <th class="text-left w-28 px-2">Km. Final</th>
                <th class="text-left px-2">Valor mínimo</th>                                                                              
            </tr>
        </thead>
        <tbody>
            @forelse ($rotas as $rota)
                <tr class="h-8">
                    <td class="border">
                        <a href="{{route('adm.configuracoes.rotas.edit', ['valorminimorota' => $rota->id ] )}}" class="text-secondary hover:text-primary">     
                            #{{ $rota->id }}
                        </a>   
                    </td>
                    <td class="text-left border px-2"> {{ number_format($rota->km_inicio, 0) }} Km</td>
                    <td class="text-left border px-2"> {{ number_format($rota->km_final, 0) }} Km</td>
                    <td class="border text-left px-2">R$ @brl($rota->valor_minimo)</td>                       
                </tr>
            @empty
                <tr>
                    <td colspan="5" rowspan="10" class="text-center align-middle"> Nenhuma rota encontrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="p-2 w-full text-center roboto">
        {{ $rotas->links() }}
    </div>
    

</div>
@endsection

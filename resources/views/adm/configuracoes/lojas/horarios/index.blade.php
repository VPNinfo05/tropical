@extends('layouts.adm')

@section('content')

    <div class="p-3">

        <x-adm-alerts />


        <form class="bg-white py-2 px-5" action="{{ route('adm.configuracoes.lojas.horarios.store', ['loja' => $loja]) }}" method="post">
            @csrf
            
            <ul class="text-red-500">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>  
                @endforeach
            </ul>
            
            @foreach ($horarios as $horario)
                <div class="grid grid-cols-12 gap-x-4 items-center">
                    <span v-cloak>
                        {{ $horario->nome }}
                    </span>
                    <horario-switcher :is-open="{{$horario->status}}" index="{{$loop->index}}"></horario-switcher>
                    <v-text-field label="inicio" type="time" class="col-start-4 col-span-2" name="hora_inicio[{{$loop->index}}]" required
                        value="{{old("hora_inicio.$loop->index") ?? date('H:i', strtotime($horario->hora_inicio))}}">
                    </v-text-field>
                    <v-text-field label="final" type="time" class="col-span-2" name="hora_final[{{$loop->index}}]" required
                        value="{{old("hora_final.$loop->index") ?? date('H:i', strtotime($horario->hora_final))}}">
                    </v-text-field>
                </div>
            @endforeach
            
            <div class="grid grid-cols-4 gap-4 my-5">
                <div>
                    <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                </div>
            </div>

        </form>
    </div>
@endsection
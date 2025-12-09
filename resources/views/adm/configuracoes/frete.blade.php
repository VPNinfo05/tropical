@extends('layouts.adm')

@section('content')

    <div class="p-3">

        <x-adm-alerts />

        <form class="bg-white m-4 py-2" action="{{ route('adm.configuracoes.set_frete') }}" method="post">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-4 gap-4 m-5 items-center">
                <x-adm-input 
                    type="number" 
                    label="Valor fixo da taxa de entrega" 
                    placeholder="0" 
                    id="frete" 
                    name="frete" 
                    min="0" 
                    value="{{ old('frete', $frete) }}" 
                    required 
                    autocomplete="off"
                />
            </div>
            
            
            <div class="grid grid-cols-4 gap-4 m-5">
                <div>
                    <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                </div>
            </div>

        </form>
    </div>
@endsection


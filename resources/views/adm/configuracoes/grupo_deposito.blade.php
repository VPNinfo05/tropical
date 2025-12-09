@extends('layouts.adm')

@section('content')

    <div class="p-3">

        <x-adm-alerts />

        <form class="bg-white m-4 py-2" action="{{ route('adm.configuracoes.set_desconto_grupo_deposito') }}" method="post">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-4 gap-4 m-5 items-center">
                <div class="flex flex-col">
                    <div class="flex items-end">
                        <x-adm-input 
                            type="number" 
                            label="Desconto do grupo de depósito" 
                            placeholder="0" 
                            id="desconto" 
                            name="desconto" 
                            min="0" 
                            max="100" 
                            value="{{ old('desconto', $desconto) }}" 
                            required 
                            autocomplete="off"
                            onkeyup="exemploDesconto()"
                            onclick="exemploDesconto()"
                            />
                        <span class="text-gray-600 text-3xl ml-1">%</span>
                    </div>
                    <span id="exemplo" class="flex text-sm text-gray-500 mt-2">Exemplo: R$:100,00 - 0% = R$:100,00</span>
                </div>

            </div>
            
            
            <div class="grid grid-cols-4 gap-4 m-5">
                <div>
                    <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                </div>
            </div>

        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function exemploDesconto()
        {
            let desconto = document.getElementById('desconto').value
            desconto = (desconto == 0)? 0 : desconto
            let exemplo = document.getElementById('exemplo')
            let calculo = (100 - (100 * (desconto / 100))).toFixed(2)
            exemplo.innerHTML = (desconto >= 0 && desconto <= 100)
            ? `Exemplo: R$:100,00 - ${desconto}% = R$:${calculo}`
            : 'Desconto deve estar entre 0% e 100%'        
        }
        window.onload = exemploDesconto();
    </script>
@endpush
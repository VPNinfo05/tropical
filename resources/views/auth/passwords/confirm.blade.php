@extends('layouts.app')

@section('content')
        
    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Confirmar Senha">
    </x-barra-superior>

    <div class="flex flex-col overflow-y-scroll items-center px-5 pb-5 h-full">

        <div class="p-5">
            <p class="roboto text-2x1 font-bold text-center">Informe sua senha de acesso novamente</p>
        </div>

        <form id="formLogin" method="POST" action="{{ route('password.confirm') }}">
            @csrf
            <div class="grid grid-cols-1 gap-4">

                <div>
                    <x-mdc-text-field-outlined
                        label="Senha"
                        icon="visibility"
                        id="password"
                        name="password"
                        value="{{ old('password') }}"
                        placeholder=""
                        required
                    />    
                    
                    @error('password')
                        <x-alert-error>
                            {{ $message }}
                        </x-alert-error>
                    @enderror 
                </div>

                @if (Route::has('password.request'))
                    <div>
                        <a class="btn btn-link" href="{{ route('password.request') }}">
                            Esqueceu a senha?
                        </a>
                    </div>
                @endif

            </div>
            
        </form>

    </div>

    <x-barra-inferior>
        <x-botao-carrinho/>
        <button class="mdc-button" onclick="$(this).attr('disabled', true); $('#formLogin').submit();">
            <div class="mdc-button__ripple"></div>
            <span class="mdc-button__label text-base text-white p-0 ">Confirmar Senha</span>
        </button>
        <x-badge-total/>
    </x-barra-inferior>

@endsection
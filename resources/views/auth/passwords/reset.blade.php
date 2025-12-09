@extends('layouts.app')

@section('content')
        
    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Alteração de Senha">
    </x-barra-superior>

    <div class="flex flex-col overflow-y-scroll items-center px-5 pb-5 h-full">

        <div class="p-5">
            <p class="roboto text-2x1 font-bold text-center">Informe sua nova Senha de acesso</p>
        </div>

        <form id="formLogin" method="POST" action="{{ route('password.update') }}">
            @csrf
            
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="grid grid-cols-1 gap-4">

                <div>
                    <x-mdc-text-field-outlined
                        label="E-mail"
                        icon="mail"
                        id="email"
                        name="email"
                        placeholder="exemplo@gmail.com"
                        value="{{ $email ?? old('email') }}"
                        required
                    />     
                    @error('email')
                        <x-alert-error>
                            {{ $message }}
                        </x-alert-error>
                    @enderror
                </div>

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

                <div>
                    <x-mdc-text-field-outlined
                        label="Confirmar Senha"
                        icon="visibility"
                        id="password_confirmation"
                        name="password_confirmation"
                        value="{{ old('password_confirmation') }}"
                        placeholder=""
                        required
                    />    
                    
                    @error('password_confirmation')
                        <x-alert-error>
                            {{ $message }}
                        </x-alert-error>
                    @enderror 
                </div>
                
            </div>
            
        </form>

    </div>

    <x-barra-inferior>
        <x-botao-carrinho/>
        <button class="mdc-button" onclick="$(this).attr('disabled', true); $('#formLogin').submit();">
            <div class="mdc-button__ripple"></div>
            <span class="mdc-button__label text-base text-white p-0 ">Alterar Senha</span>
        </button>
        <x-badge-total/>
    </x-barra-inferior>

@endsection
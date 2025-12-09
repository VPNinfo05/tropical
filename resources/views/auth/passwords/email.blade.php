@extends('layouts.app')

@section('content')
        
    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Esqueci minha senha">
    </x-barra-superior>

    <div class="flex flex-col overflow-y-scroll items-center px-5 pb-5 h-full">

        <div class="p-5">
            <p class="roboto text-2x1 font-bold text-center">Enviaremos um e-mail com link para alterar sua senha</p>
        </div>

        @if (session('status'))
            <div class="text-green-500">
                {{ session('status') }}
            </div>
        @endif

        <form id="formReset" method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="grid grid-cols-1 gap-4">

                <div>
                    <x-mdc-text-field-outlined
                        label="E-mail"
                        icon="mail"
                        id="email"
                        name="email"
                        placeholder="exemplo@gmail.com"
                        value="{{ old('email') }}"
                        required
                    />     
                    @error('email')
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
        <button class="mdc-button" onclick="$(this).attr('disabled', true); $('#formReset').submit();">
            <div class="mdc-button__ripple"></div>
            <span class="mdc-button__label text-base text-white p-0 ">Enviar E-mail com Link</span>
        </button>
        <x-badge-total/>
    </x-barra-inferior>

@endsection

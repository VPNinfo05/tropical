@extends('layouts.app')

@section('content')
        
    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Verificação de E-mail">
    </x-barra-superior>

    <div class="flex flex-col overflow-y-scroll items-center px-5 pb-5 h-full">

        <div class="p-5">
            <p class="roboto text-2x1 font-bold text-center"> {{ __('Before proceeding, please check your email for a verification link.') }} </p>
            <p class="roboto text-2x1 font-bold text-center"> {{ __('If you did not receive the email') }} </p>
        </div>

        @if (session('resent'))
            <div class="text-green-500">
                {{ __('A fresh verification link has been sent to your email address.') }}
            </div>
        @endif
        
        <form id="formLogin" method="POST" action="{{ route('verification.resend') }}">
            @csrf
        </form>

    </div>

    <x-barra-inferior>
        <x-botao-carrinho/>
        <button class="mdc-button" onclick="$(this).attr('disabled', true); $('#formLogin').submit();">
            <div class="mdc-button__ripple"></div>
            <span class="mdc-button__label text-base text-white p-0 ">Reenviar Link Senha</span>
        </button>
        <x-badge-total/>
    </x-barra-inferior>

@endsection
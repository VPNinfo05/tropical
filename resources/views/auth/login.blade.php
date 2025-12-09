@extends('layouts.app')

@section('content')
        
    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Login">
    </x-barra-superior>

    <div class="flex flex-col overflow-y-scroll items-center px-5 pb-5 h-full">

        <div class="p-5">
            <p class="roboto text-2x1 font-bold text-center">Falta pouco!</p>
            <p class="roboto text-2x1 font-bold text-center">Basta entrar com sua conta.</p>
        </div>
    
        <div id="list">
            <table class="m-auto border-separate" style="border-spacing: 0 1em;">
                <tbody>

                    <x-login-table-tr-item link="{{ route('auth.login.social', ['driver' => 'facebook']) }}" label="ENTRAR COM FACEBOOK" img="{{asset('images/facebook.png')}}" alt="login facebook">
                    </x-login-table-tr-item>

                    {{-- <x-login-table-tr-item link="" link_standby="{{ route('auth.login.social', ['driver' => 'google']) }}" label="ENTRAR COM GOOGLE" img="{{asset('images/google.png')}}" alt="login google">
                    </x-login-table-tr-item> --}}

                    <x-login-table-tr-item link="{{ route('auth.login.email') }}" label="ENTRAR COM E-MAIL" icon="alternate_email">
                    </x-login-table-tr-item>

                    <x-login-table-tr-item link="{{ route('register') }}" label="CRIAR CONTA" icon="add_box">
                    </x-login-table-tr-item>

                </tbody>
            </table>
        </div>
            
    </div>
           
@endsection

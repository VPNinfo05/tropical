@extends('layouts.app')

@section('content')
        
    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Login com E-mail">
    </x-barra-superior>

    <div class="flex flex-col items-center w-full md:w-1/2 lg:w-1/4 flex-grow-0 m-auto px-4">

        <h1 class="text-lg font-bold text-center">Informe seu e-mail e a senha cadastrada.</h1>

        <form id="formLogin" method="POST" action="{{ route('login') }}" class="mt-5 flex flex-col w-full">
            @csrf
            {{-- E-mail --}}
            <div>
                <v-text-field
                    label="E-mail"
                    id="email"
                    name="email"
                    placeholder="exemplo@gmail.com"
                    value="{{ old('email') }}"
                    required
                ></v-text-field>

                @error('email')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror
            </div>
            {{-- Senha --}}
            <div>
                <v-text-field
                    label="Senha"
                    id="password"
                    name="password"
                    value="{{ old('password') }}"
                    placeholder="******"
                    :type="showPassword ? 'text' : 'password'"
                    :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                    @click:append="showPassword = !showPassword"
                    required
                ></v-text-field>    
                
                @error('password')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror 
            </div>
            {{-- Lembrar de mim --}}
            <v-checkbox
                color="red"
                label="Continuar Logado"
                name="remember" 
                id="remember"
            ></v-checkbox>
            {{-- Esqueci a senha --}}
            @if (Route::has('password.request'))
                <a class="text-center" href="{{ route('password.request') }}">
                    Esqueceu a senha?
                </a>
            @endif
        </form>
    </div>

    <x-barra-inferior>
        <x-botao-carrinho/>
        <v-btn
            text
            type="submit"
            form="formLogin"
            class="text-white"
        >
        Entrar
        </v-btn>
        <x-badge-total/>
    </x-barra-inferior>

@endsection

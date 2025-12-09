@extends('layouts.app')

@section('content')
        
    <x-mdc-drawer/>
    <x-barra-superior navegacao="menu" titulo="Criar conta com e-mail">
    </x-barra-superior>

    <div class="flex flex-col items-center w-full md:w-1/2 lg:w-1/4 flex-grow-0 m-auto px-4">

        <p class="text-lg font-bold text-center">Informe seu e-mail e uma senha de 8 dígitos para cadastro.</p>

        <form id="formRegister" method="POST" action="{{ route('register') }}" class="mt-5 flex flex-col w-full"> 
            @csrf
            {{-- Username --}}
            <div>
                <v-text-field
                    label="Nome"
                    append-icon="account_circle"
                    id="name"
                    name="name"
                    placeholder="Nome do usuário"
                    value="{{ old('name') }}"
                    required
                ></v-text-field>  

                @error('name')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror
            </div>
            {{-- E-mail --}}
            <div>
                <v-text-field
                    label="E-mail"
                    append-icon="mail"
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
                    value=""
                    placeholder="Crie uma senha"
                    :type="showPassword ? 'text' : 'password'"
                    :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                    @click:append="showPassword = !showPassword"
                    minlength="8"
                    required
                ></v-text-field> 
                
                @error('password')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror 
            </div>
            {{-- Confirmar Senha --}}
            <div>
                <v-text-field
                    label="Confirmar Senha"
                    id="password-confirmation"
                    name="password_confirmation"
                    value=""
                    placeholder="Repita a senha"
                    :type="showPassword ? 'text' : 'password'"
                    :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                    @click:append="showPassword = !showPassword"
                    required
                    minlength="8"
                ></v-text-field> 
                
                @error('password_confirmation')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror 
            </div>
        </form>
        
    </div>

    <x-barra-inferior>
        <x-botao-carrinho/>
        <v-btn
            text
            type="button"
            form="formLogin"
            class="text-white"
            onclick="$('#form-submit').click(); if($('#formRegister')[0].checkValidity()){ $(this).attr('disabled', true);}"
        >
            Entrar
        </v-btn>
        <input type="submit" id="form-submit" form="formRegister" hidden>
        <x-badge-total/>
    </x-barra-inferior>

    @endsection
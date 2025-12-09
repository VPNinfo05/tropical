@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" titulo="Atualizar cadastro" route="{{route('users.show')}}">
    </x-barra-superior>

    <div class="p-4 overflow-y-auto">
        
        @if (Session::has('success'))
            <v-alert class="bg-primary text-white" border="bottom" dark dismissible>
                {{Session::get('success')}}
            </v-alert>
        @elseif(Session::has('error'))
            <v-alert color="pink darken-1" border="bottom" dark dismissible>
                {{Session::get('error')}}
            </v-alert>
        @endif

        <form id="form-cadastro" action="{{route('users.update_password')}}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nova senha --}}
            <div class="flex flex-col">
                <v-text-field
                    label="Senha"
                    id="password"
                    name="password"
                    placeholder="********"
                    :type="showPassword ? 'text' : 'password'"
                    :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                    @click:append="showPassword = !showPassword"
                    minlength="8"
                    required
                    filled
                ></v-text-field>    
  
                @error('password')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror
            </div>

            {{-- Confirmar senha --}}
            <div class="flex flex-col">
                <v-text-field
                    label="Confirmar Senha"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="********"
                    :type="showPassword ? 'text' : 'password'"
                    :append-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                    @click:append="showPassword = !showPassword"
                    minlength="8"
                    required
                    filled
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
        <x-mdc-text-button class="text-white ml-auto mr-auto" form="form-cadastro">
            Salvar
        </x-mdc-text-button>
    </x-barra-inferior>

@endsection
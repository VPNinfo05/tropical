@extends('layouts.app')

@section('content')

    <x-barra-superior navegacao="route" titulo="Atualizar cadastro" route="{{route('users.show')}}">
    </x-barra-superior>

    <div class="p-4 overflow-y-scroll">

        @if (Session::has('success'))
            <v-alert class="bg-primary text-white" border="bottom" dark dismissible>
                {{Session::get('success')}}
            </v-alert>
        @elseif(Session::has('error'))
            <v-alert color="pink darken-1" border="bottom" dark dismissible>
                {{Session::get('error')}}
            </v-alert>
        @endif

        <form id="form-cadastro" action="{{route('users.update')}}" method="POST">
            @csrf
            @method('PUT')

            {{-- Nome --}}
            <div class="flex flex-col">
                <x-mdc-text-field
                    label="Nome"
                    id="nome"
                    name="nome"
                    placeholder="Nome completo"
                    required
                    value="{{old('nome', $user->name)}}"
                />
                @error('nome')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror
            </div>

            {{-- E-mail --}}
            <div class="flex flex-col mt-4">
                <x-mdc-text-field
                    label="E-mail"
                    id="email"
                    name="email"
                    type="email"
                    placeholder="exemplo@email.com"
                    required
                    value="{{old('email', $user->email)}}"
                />
                @error('email')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror
            </div>

            {{-- Celular --}}
            <div class="flex flex-col mt-4">
                <x-mdc-text-field
                    label="Celular"
                    id="celular"
                    name="celular"
                    placeholder="(XX) XXXXX-XXXX"
                    required
                    value="{{old('celular', $user->cliente->celular)}}"
                />
                @error('celular')
                    <x-alert-error>
                        {{ $message }}
                    </x-alert-error>
                @enderror
            </div>

            {{-- Telefone --}}
            <div class="flex flex-col mt-4">
                <x-mdc-text-field
                    label="Telefone"
                    id="telefone"
                    name="telefone"
                    placeholder="(XX) XXXX-XXXX"
                    value="{{old('telefone', $user->cliente->telefone)}}"
                />
                @error('telefone')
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

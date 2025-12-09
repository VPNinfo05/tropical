@extends('layouts.app')

@section('content')

    <x-mdc-drawer/>

    <x-barra-superior navegacao="menu" titulo="Minha conta">
    </x-barra-superior>

    <div class="flex bg-white p-4 flex-grow-0 items-center shadow-lg z-10">
        <i class="material-icons-outlined text-6xl flex-grow-0 my-auto mr-2 text-gray-600">
            account_circle
        </i>
        <div class="flex flex-col flex-grow">
            <h1 class="text-xl font-bold text-gray-600">{{$user->cliente->nome}}</h1>
            <p class="text-sm text-gray-500">{{$user->email}}</p>
        </div>
    </div>

    <div class="bg-gray-200 flex flex-col flex-grow p-4">

        <v-card href="{{route('users.edit')}}" class="flex items-center bg-white rounded shadow-md text-lg tracking-wide p-4 flex-grow-0 text-gray-600" >
            Alterar Cadastro
            <i class="material-icons-outlined text-3xl ml-auto">keyboard_arrow_right</i>
        </v-card>

        <v-card href="{{route('users.edit_password')}}" class="flex items-center bg-white rounded shadow-md text-lg tracking-wide p-4 flex-grow-0 mt-4 text-gray-600">
            Alterar Senha
            <i class="material-icons-outlined text-3xl ml-auto">keyboard_arrow_right</i>
        </v-card>

        <v-card href="{{route('endereco.index')}}" class="flex items-center bg-white rounded shadow-md text-lg tracking-wide p-4 flex-grow-0 mt-4 text-gray-600">
            Meus Endereços
            <i class="material-icons-outlined text-3xl ml-auto">keyboard_arrow_right</i>
        </v-card>
    </div>


@endsection

@extends('layouts.adm')

@section('content')

<div class="p-3">

    <v-card class="mb-5 p-4" v-cloak outlined>
        <form action="{{route('adm.users.index')}}" method="GET" class="flex flex-col flex-grow p-2">
            @csrf
            {{-- Inputs --}}
            <div class="grid grid-cols-4 gap-x-4">
                   {{-- <x-adm-input 
                        label="CPF"
                        id="search.cpf"
                        name="search[cpf]"
                        value="{{Request::input('search.cpf')}}"
                        placeholder="000.000.000-00"
                    /> --}}
                   <x-adm-input 
                        label="Nome"
                        id="search.nome"
                        name="search[nome]"
                        value="{{Request::input('search.nome')}}"
                        placeholder="Nome do usuário"
                    />
                   <x-adm-input 
                        label="E-mail"
                        id="search.email"
                        name="search[email]"
                        value="{{Request::input('search.email')}}"
                        placeholder="exemplo@email.com"
                    />
            </div>
            {{-- Botões --}}
            <div class="flex items-stretch mt-4">
                <v-btn class="bg-primary w-44 mr-4" type="submit" dark>Consultar</v-btn>
                <v-btn href="{{route('adm.users.create')}}" class="text-primary border-primary w-44" type="button" outlined>Novo</v-btn>
            </div>
        </form>
    </v-card>

    

        <table class="w-full text-center bg-white roboto w-full">
            <thead>
                <tr class="bg-secondary text-white">
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Status</th>
                    <th>Telefone</th>
                    <th>Celular</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr class="h-10 border-b">
                        <td class="py-2 text-primary border-r" scope="row">
                            <a href="{{route('adm.users.edit', ['user' => $user->id ])}}">
                                {{$user->name}}
                            </a>
                        </td>
                        <td class="border-r">{{$user->email}}</td>
                        <td class="border-r">{{$user->cliente->status == 1? 'Ativo' : 'Inativo'}}</td>
                        <td class="border-r">{{$user->cliente->telefone}}</td>
                        <td>{{$user->cliente->celular}}</td>
                        
                    </tr>
                                        
                @endforeach
            </tbody>
        </table>

    

</div>
@endsection
@extends('layouts.adm')

@section('content')

<div class="p-3">
    
    <v-card class="mb-5 p-4" v-cloak outlined>
        <form action="{{route('adm.clientes.index')}}" method="GET" class="flex flex-col flex-grow p-2">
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
                        placeholder="Nome do cliente"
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
                <v-btn href="{{route('adm.clientes.create')}}" outlined class="text-primary w-44" type="button">Novo</v-btn>
            </div>
        </form>
    </v-card>

    

        <table class="my-5 p-2 w-full text-center bg-white roboto">
            <thead>
                <tr class="bg-secondary text-white">
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Celular</th>
                    <th>Telefone</th>
                    <th>Endereço</th>
                    <th>Nº</th>
                    <th>Bairro</th>
                    <th>Cidade</th>
                    <th>Cep</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($clientes as $cliente)
                    <tr class="h-10 border-b">
                        <td scope="row" class="border-r">
                            <a href="{{route('adm.clientes.edit', ['cliente' => $cliente->id ])}}">
                                {{$cliente->nome}}
                            </a>
                        </td>
                        <td class="border-r">{{$cliente->user->email}}</td>
                        <td class="border-r">{{$cliente->celular}}</td>
                        <td class="border-r">{{$cliente->telefone}}</td>
                        <td colspan="5"></td>
                    </tr>
                    @foreach ($cliente->user->enderecos->where('status', 1) as $endereco)
                    <tr class="h-8 border-b bg-gray-200 ">
                        <td colspan="4" class="border border-gray-400">
                        </td>
                        <td class="border border-gray-400">{{$endereco->logradouro}}</td>
                        <td class="border border-gray-400">{{$endereco->numero}}</td>
                        <td class="border border-gray-400">{{$endereco->bairro}}</td>
                        <td class="border border-gray-400">{{$endereco->cidade}}</td>
                        <td class="border border-gray-400">{{$endereco->cep}}</td>
                    </tr>
                    @endforeach
                    
                @endforeach
            </tbody>
        </table>
        <div class="p-2 w-full text-center roboto">
            {{ $clientes->appends(Request::except('_token'))->links() }}
        </div>
    </v-card>

</div>
@endsection
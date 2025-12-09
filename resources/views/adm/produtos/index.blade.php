@extends('layouts.adm')

@section('content')

    <div class="p-3">

        <v-card class="mb-5 p-4" v-cloak outlined>
            <form action="{{ route('adm.produtos.index') }}" method="GET" class="flex flex-col flex-grow p-2">
                @csrf
                {{-- Inputs --}}
                <div class="grid grid-cols-4 gap-x-4">
                    <x-adm-input label="Nome" id="search.nome" name="search[nome]"
                        value="{{ Request::input('search.nome') }}" placeholder="Nome do produto" />
                </div>
                {{-- Botões --}}
                <div class="flex items-stretch mt-4">
                    <v-btn class="bg-primary w-44 mr-4" type="submit" dark>Consultar</v-btn>
                    <v-btn href="{{ route('adm.produtos.create') }}" class="text-primary border-primary w-44" type="button"
                        outlined>Novo</v-btn>
                </div>
            </form>
        </v-card>

        

            <table class="w-full text-center bg-white roboto w-full">
                <thead>
                    <tr class="bg-secondary text-white">
                        <th>Nome</th>
                        <th class="text-left pl-2">Descrição</th>
                        <th>Ordem</th>
                        <th>Status</th>
                        <th>Preço</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produtos as $produto)
                        <tr class="h-10 border-b">
                            <td class="py-2 text-secondary hover:text-primary border-r" scope="row">
                                <a href="{{ route('adm.produtos.edit', ['produto' => $produto->id]) }}">
                                    {{ $produto->nome }}
                                </a>
                            </td>
                            <td class="border-r text-left px-2">{{ $produto->descricao }}</td>
                            <td class="border-r">{{ $produto->ordem }}</td>
                            <td class="border-r">{{ $produto->status == 1 ? 'Ativo' : 'Inativo' }}</td>
                            <td class="border-r">R$ @brl($produto->preco)</td>

                        </tr>

                    @endforeach
                </tbody>
            </table>

            <div class="p-2 w-full text-center roboto">
                {{ $produtos->appends(Request::except('_token'))->links() }}
            </div>

        

    </div>
@endsection

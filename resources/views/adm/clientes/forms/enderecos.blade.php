<x-adm-section-diviser class="w-full my-4">
    Endereço
    <a class="ml-auto material-icons" href="{{route('adm.clientes.enderecos.create', ['cliente' => $cliente])}}">
        add
    </a>
</x-adm-section-diviser>

<table class="w-full text-center bg-white roboto mb-4">
    <thead>
        <tr class="bg-secondary text-white">
            <th>ID</th>
            <th>Nome</th>
            <th>CEP</th>
            <th>Logradouro</th>
            <th>Número</th>
            <th>Bairro</th>
            <th>Cidade</th>
            <th>UF</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($enderecos->where('status', 1) as $endereco)
            <tr>
                <td><a href="{{route('adm.clientes.enderecos.edit', ['cliente' => $cliente, 'endereco' => $endereco])}}" class="text-green-400">
                    {{$endereco->id}}
                </a></td>
                <td>{{$endereco->nome}}</td>
                <td>{{$endereco->cep}}</td>
                <td>{{$endereco->logradouro}}</td>
                <td>{{$endereco->numero}}</td>
                <td>{{$endereco->bairro}}</td>
                <td>{{$endereco->cidade}}</td>
                <td>{{$endereco->uf}}</td>
            </tr>
        @empty

        @endforelse
    </tbody>
</table>

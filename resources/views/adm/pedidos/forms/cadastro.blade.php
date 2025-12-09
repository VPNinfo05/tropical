<x-adm-section-diviser>
    Cadastro
</x-adm-section-diviser>


<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input 
        label="Cliente"
        id="cliente.nome"
        name="cliente[nome]"
        value="{{old('cliente.nome', $pedido->cliente->nome) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="E-mail"
        id="cliente.email"
        name="cliente[email]"
        value="{{old('cliente.email', $pedido->cliente->user->email) }}"
        type="email"
        readonly
        disabled
    />
    <x-adm-input 
        label="Telefone"
        id="cliente.telefone"
        name="cliente[telefone]"
        value="{{old('cliente.telefone', $pedido->cliente->telefone) }}"
        readonly
        disabled
    />
    <x-adm-input 
        label="Celular"
        id="cliente.celular"
        name="cliente[celular]"
        value="{{old('cliente.celular', $pedido->cliente->celular) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="CEP"
        id="endereco.cep"
        name="endereco[cep]"
        value="{{old('endereco.cep', $pedido->endereco->cep) }}"
        readonly
        disabled
    />
    <x-adm-input 
        label="Endereço"
        id="endereco.logradouro"
        name="endereco[logradouro]"
        value="{{old('endereco.logradouro', $pedido->endereco->logradouro) }}"
        readonly
        disabled
    />
    <x-adm-input 
        label="Número"
        id="endereco.numero"
        name="endereco[numero]"
        value="{{old('endereco.numero', $pedido->endereco->numero) }}"
        readonly
        disabled
    />
    <x-adm-input 
        label="Bairro"
        id="endereco.bairro"
        name="endereco[bairro]"
        value="{{old('endereco.bairro', $pedido->endereco->bairro) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="Cidade"
        id="endereco.cidade"
        name="endereco[cidade]"
        value="{{old('endereco.cidade', $pedido->endereco->cidade) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="UF"
        id="endereco.uf"
        name="endereco[uf]"
        value="{{old('endereco.uf', $pedido->endereco->uf) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="Complemento"
        id="endereco.complemento"
        name="endereco[complemento]"
        value="{{old('endereco.complemento', $pedido->endereco->complemento) }}"
        readonly
        disabled
    />
    
</div>
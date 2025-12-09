<x-adm-section-diviser>
    Cadastro
</x-adm-section-diviser>


<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input 
        label="Cliente"
        id="nome"
        name="nome"
        value="{{old('nome', $cliente->nome) }}"
        required
    />

    <x-adm-input 
        label="E-mail"
        id="email"
        name="email"
        value="{{old('email', optional($cliente->user)->email) }}"
        type="email"
        required
    />
    <x-adm-input 
        label="Telefone"
        id="telefone"
        name="telefone"
        value="{{old('telefone', $cliente->telefone) }}"
        
    />
    <x-adm-input 
        label="Celular"
        id="celular"
        name="celular"
        value="{{old('celular', $cliente->celular) }}"
        
    />

    <x-adm-select-array 
        label="Grupo Depósito"
        id="e_grupo_deposito"
        name="e_grupo_deposito"
        required
    >
        @foreach ([0 => 'Não', 1 => 'Sim'] as $key => $label)
            <option value="{{$key}}"
                {{ old('e_grupo_deposito', $cliente->e_grupo_deposito == $key )? 'selected' : ''}}
            >{{$label}}</option>
        @endforeach
        
    </x-adm-select-array>

    <x-adm-select-array 
        label="Cliente VIP"
        id="e_cliente_vip"
        name="e_cliente_vip"
        required
    >
        @foreach ([0 => 'Não', 1 => 'Sim'] as $key => $label)
            <option value="{{$key}}"
                {{ old('e_cliente_vip', $cliente->e_cliente_vip == $key )? 'selected' : ''}}
            >{{$label}}</option>
        @endforeach
        
    </x-adm-select-array>

    <x-adm-select-array 
        label="Status"
        id="status"
        name="status"
        required
    >
        @foreach ([0 => 'Inativo', 1 => 'Ativo'] as $key => $label)
            <option value="{{$key}}"
                {{ old('status', $cliente->status == $key )? 'selected' : ''}}
            >{{$label}}</option>
        @endforeach
        
    </x-adm-select-array>

    <div></div>

     {{-- Senha como required se for Create e nullable se for Update--}}
    @if (Route::is('adm.clientes.create'))
        <x-adm-input 
            type="password"
            label="Senha"
            id="senha"
            name="senha"  
            minlength="8"
            required
        />

        <x-adm-input 
            type="password"
            label="Confirmar Senha"
            id="senha_confirmation"
            name="senha_confirmation"    
            minlength="8"
            required
        />

    @elseif(Route::is('adm.clientes.edit'))
        <x-adm-input 
            type="password"
            label="Senha"
            id="senha"
            name="senha"  
            minlength="8"
        />

        <x-adm-input 
            type="password"
            label="Confirmar Senha"
            id="senha_confirmation"
            name="senha_confirmation"    
            minlength="8"
        />
        
    @endif

    
</div>
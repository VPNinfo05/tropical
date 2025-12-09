<x-adm-section-diviser>
    Cadastro
</x-adm-section-diviser>


<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input 
        label="Nome"
        id="nome"
        name="nome"
        value="{{old('nome', optional($user)->name) }}"
        required
    />

    <x-adm-input 
        label="E-mail"
        id="email"
        name="email"
        value="{{old('email', optional($user)->email) }}"
        type="email"
        required
    />
    <x-adm-input 
        label="Telefone"
        id="telefone"
        name="telefone"
        value="{{old('telefone', optional($user->cliente)->telefone) }}"
        
    />
    <x-adm-input 
        label="Celular"
        id="celular"
        name="celular"
        value="{{old('celular', optional($user->cliente)->celular) }}"
        
    />

    <x-adm-select-array 
        label="Grupo Depósito"
        id="e_grupo_deposito"
        name="e_grupo_deposito"
        required
    >
        @foreach ([0 => 'Não', 1 => 'Sim'] as $key => $label)
            <option value="{{$key}}"
                {{ old('e_grupo_deposito', optional($user->cliente)->e_grupo_deposito) == $key? 'selected' : ''}}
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
                {{ old('e_cliente_vip', optional($user->cliente)->e_cliente_vip) == $key? 'selected' : ''}}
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
                {{ old('status', optional($user->cliente)->status) == $key? 'selected' : ''}}
            >{{$label}}</option>
        @endforeach
        
    </x-adm-select-array>

    <x-adm-select-array 
        label="Loja"
        id="loja"
        name="loja"
        required
    >
        @foreach ($lojas as $loja)
            <option value="{{$loja->id}}"
                {{ old('loja', optional($user->funcionario)->loja_id) == $loja->id? 'selected' : ''}}
            >{{$loja->nome}}</option>
        @endforeach
    </x-adm-select-array>

    {{-- Senha como required se for Create e nullable se for Update--}}
    @if (Route::is('adm.users.create'))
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

    @elseif(Route::is('adm.users.edit'))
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
<x-adm-section-diviser>
    Produto
</x-adm-section-diviser>


<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input label="Produto" id="nome" name="nome" value="{{ old('nome', $produto->nome) }}" required />

    <x-adm-input label="Descrição" id="descricao" name="descricao"
        value="{{ old('descricao', $produto->descricao) }}" />

    <x-adm-input label="Preço" id="preco" name="preco" type="number" step="0.01"
        value="{{ old('preco', $produto->preco) }}" required />

    <div class="hidden">

        <x-adm-select-array label="App Destaque" id="e_destaque" name="e_destaque" required>
            @foreach ([0 => 'Não', 1 => 'Sim'] as $key => $label)
                <option value="{{ $key }}"
                    {{ old('e_destaque', $produto->e_destaque == $key) ? 'selected' : '' }}>{{ $label }}
                </option>
            @endforeach

        </x-adm-select-array>
    </div>

    <x-adm-select-array label="Categoria" id="categoria_id" name="categoria_id" required>
        @foreach ($categorias as $item)
            <option value="{{ $item->id }}"
                {{ old('categoria_id', $produto->categoria_id == $item->id) ? 'selected' : '' }}>{{ $item->nome }}
            </option>
        @endforeach

    </x-adm-select-array>

    <x-adm-select-array label="Status" id="status" name="status" required>
        @foreach ([0 => 'Inativo', 1 => 'Ativo'] as $key => $label)
            <option value="{{ $key }}" {{ old('status', $produto->status == $key) ? 'selected' : '' }}>
                {{ $label }}</option>
        @endforeach

    </x-adm-select-array>

    <x-adm-input type="number" label="Ordem" placeholder="Ordem no App" id="ordem" min="0" name="ordem"
        value="{{ old('ordem', $produto->ordem) }}" required />

    <x-adm-input type="number" label="Estoque Atual" placeholder="Saldo atual do Estoque" id="estoque" min="0" name="estoque"
        value=""/>

</div>

<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input label="Nome" id="nome" name="nome" value="{{ old('nome', $elemento->nome) }}" required />

    <x-adm-select-array label="Status" id="status" name="status" required>
        @foreach ([0 => 'Não', 1 => 'Sim'] as $key => $label)
            <option value="{{ $key }}" {{ old('status', $elemento->status == $key) ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </x-adm-select-array>

    <x-adm-input label="Descrição" id="descricao" name="descricao" value="{{ old('descricao', $elemento->descricao) }}" />
    
</div>
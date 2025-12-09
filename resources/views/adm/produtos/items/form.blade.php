<x-adm-section-diviser>
    Sabor
</x-adm-section-diviser>

<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-select-array label="Sabor" id="elemento_id" name="elemento_id" required>
        @foreach ($elementos as $elemento)
            <option value="{{$elemento->id}}"
                {{ old('elemento_id', $item->elemento_id) == $elemento->id? 'selected' : ''}}
            >{{$elemento->nome}}</option>
        @endforeach
    </x-adm-select-array>


    <x-adm-select-array label="Status" id="status" name="status" required>
        @foreach ([1 => 'Ativo', 0 => 'Esgotado', -1 => 'Oculto'] as $key => $label)
            <option value="{{$key}}"
                {{ old('status', $item->status) == $key? 'selected' : ''}}
            >{{$label}}</option>
        @endforeach
    </x-adm-select-array>

</div>

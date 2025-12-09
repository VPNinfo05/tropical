@props(['value' => '', 'id' => 'cliente.uf', 'name' => 'cliente[uf]'])

<x-adm-select-array 
    label="UF"
    :id="$id"
    :name="$name"
    required
>
@foreach (['RJ','SP','SC'] as $uf)
    <option value="{{$uf}}"
        {{ ( $value == $uf )? 'selected' : ''}}
    >{{$uf}}</option>
@endforeach

</x-adm-select-array>
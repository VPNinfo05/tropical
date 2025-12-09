<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input type="number" min="0" label="Km início" placeholder="0 Km" id="km_inicio" name="km_inicio" value="{{ old('km_inicio', $valorminimorota->km_inicio) }}" required/>

    <x-adm-input type="number" min="0" label="Km final" placeholder="0 Km" id="km_final" name="km_final" value="{{ old('km_final', $valorminimorota->km_final) }}" required/>

    <x-adm-input type="number" min="0" label="Valor mínimo" placeholder="0" id="valor_minimo" name="valor_minimo" value="{{ old('valor_minimo', $valorminimorota->valor_minimo) }}" required/>

</div>

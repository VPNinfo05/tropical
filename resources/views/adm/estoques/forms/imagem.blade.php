<x-adm-section-diviser>
    Imagem
</x-adm-section-diviser>

<div class="grid grid-cols-12 gap-4 m-5">
    <v-img
        class="col-span-2"
        height="150"
        src="{{$produto->getImagemPath()}}"
        contain
    ></v-img>

    <div
        class="col-span-4"
    >
        <x-adm-input label="Esteira" id="nome" name="nome" value="{{ $estoqueesteira->nome }}" readonly/>
    </div>

</div>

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
    <input   
        class="col-span-10 self-end"
        type="file"     
        id="foto"
        name="foto"      
        accept="image/*"      
        @if(optional($produto->imagem)->path)
            label="Alterar Foto"        
        @else
            label="Adicionar Foto"        
        @endif
    />
</div>
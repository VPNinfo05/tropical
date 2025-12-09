<x-adm-section-diviser>
    Produto
</x-adm-section-diviser>


<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input label="Produto" id="nome" name="nome" value="{{ old('nome', $produto->nome) }}" readonly/>

    <x-adm-input label="Descrição" id="descricao" name="descricao"
        value="{{ old('descricao', $produto->descricao) }}" readonly/>

    <x-adm-input label="Categoria" id="categoria_id" name="categoria_id" value="{{ $produto->categoria->nome }}" readonly/>

    <x-adm-input label="Status" id="status" name="status" value="{{ $produto->status == 0 ? 'Inativo' : 'Ativo' }}" readonly/>

</div>

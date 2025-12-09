<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input label="Nome" placeholder="Nome" id="nome" name="nome" value="{{ old('nome', $categoria->nome) }}" required />

    <x-adm-input type="number" label="Ordem" placeholder="Ordem no App" id="ordem" min="0" name="ordem" value="{{ old('ordem', $categoria->ordem) }}" required />

    <x-adm-input label="Descrição" placeholder="Descrição" id="descricao" name="descricao" value="{{ old('descricao', $categoria->descricao) }}" />

</div>
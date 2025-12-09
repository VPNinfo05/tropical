<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input label="Nome" id="nome" name="nome" value="{{ old('nome', $estoqueesteira->nome) }}" required />

    <x-adm-input label="HOSTNAME" id="hostname" name="hostname" value="{{ old('hostname', $estoqueesteira->hostname) }}" required />

    <x-adm-input label="Local" id="local" name="local" value="{{ old('local', $estoqueesteira->local) }}" />

</div>

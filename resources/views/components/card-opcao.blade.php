@props(['nome' => 'Nome', 'opcaoId' => 0, 'quantidade' => 0])

@props(['nome' => 'Nome', 'opcaoId' => 0])

<div opcao-nome="{{$nome}}" class="card mt-3">
    <div class="flex items-center px-2 py-3">
        <input type="hidden" name="item[opcao][{{$opcaoId}}][id]" value="{{$opcaoId}}">
        <input readonly name="item[opcao][{{$opcaoId}}][nome]" value="{{$nome}}" class="cursor-default">
        <v-botao-quantidade :opcao-id="{{$opcaoId}}"/>
    </div>
</div> 
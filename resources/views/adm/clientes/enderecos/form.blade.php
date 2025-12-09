
<div class="grid grid-cols-4 gap-4 m-5">
    <x-adm-input 
        label="Nome"
        id="nome"
        name="nome"
        value="{{old('nome', $endereco->nome) }}"
        required
    />
    <x-adm-input 
        label="CEP"
        id="cep"
        name="cep"
        value="{{old('cep', $endereco->cep) }}"
        onchange="pesquisacep(event)"
        required
    />
    <x-adm-input 
        label="Endereço"
        id="logradouro"
        name="logradouro"
        value="{{old('logradouro', $endereco->logradouro) }}"
        required
    />
    <x-adm-input 
        label="Número"
        id="numero"
        name="numero"
        value="{{old('numero', $endereco->numero) }}"
        
    />
    <x-adm-input 
        label="Bairro"
        id="bairro"
        name="bairro"
        value="{{old('bairro', $endereco->bairro) }}"
        required
    />
    
    <x-adm-input 
        label="Cidade"
        id="cidade"
        name="cidade"
        value="{{old('cidade', $endereco->cidade) }}"
        required
    />
    
    <x-adm-select-uf 
        id="uf"
        name="uf"
        value="{{old('uf', $endereco->uf) }}"
    />
    
    <x-adm-input 
        label="Complemento"
        id="complemento"
        name="complemento"
        value="{{old('complemento', $endereco->complemento) }}"
        
    />

    @if ( Route::is('*.edit'))
        <x-adm-select-array label="Status" id="status" name="status" required>
        @foreach ([0 => 'Inativo', 1 => 'Ativo'] as $key => $label)
            <option value="{{ $key }}"
                {{ old('status', $endereco->status == $key) ? 'selected' : '' }}>{{ $label }}
            </option>
        @endforeach

        </x-adm-select-array>
    @endif

</div>

@push('scripts')
    <script>

    function pesquisacep(event) {
        console.log('teste')
    var valor = event.target.value;
    //Nova variável "cep" somente com dígitos.
    var cep = valor.replace(/\D/g, '');

    //Verifica se campo cep possui valor informado.
    if (cep != "") {

        //Expressão regular para validar o CEP.
        var validacep = /^[0-9]{8}$/;

        //Valida o formato do CEP.
        if(validacep.test(cep)) {

            //Preenche os campos com "..." enquanto consulta webservicevent.
            document.getElementById("logradouro").value = "...";
            $.getJSON("https://viacep.com.br/ws/"+ cep +"/json/?callback=?", meu_callback);

        } //end if.
        else {
            //cep é inválido.
            limpa_formulário_cep();
            document.getElementById("logradouro").value = "Formato de CEP inválido.";
        }
    } //end if.
    else {
        //cep sem valor, limpa formulário.
        limpa_formulário_cep();
    }
};

//Limpa valores do formulário de cep.
function limpa_formulário_cep() {
    document.getElementById("logradouro").value = ""
    document.getElementById("bairro").value = ""
    document.getElementById("cidade").value = ""
    document.getElementById("uf").value = ""
}




function meu_callback(conteudo) {
    if (!("erro" in conteudo)) {
        //Atualiza os campos com os valores.
        $('#campo-logradouro').children('label').addClass('mdc-text-field--label-floating')
        $('#campo-logradouro').children('.mdc-floating-label').addClass('mdc-floating-label--float-above')
        $('#logradouro').val( conteudo.logradouro);
        $('#bairro').val( conteudo.bairro);
        $('#cidade').val( conteudo.localidade);
        $('#uf').val(conteudo.uf);               
         
    } //end if.
    else {
        //CEP não Encontrado.
        limpa_formulário_cep();
        $('#logradouro').val( "CEP não encontrado.");
    }
}

    
        
    </script>
@endpush
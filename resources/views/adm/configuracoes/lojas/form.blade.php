<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input label="Nome" placeholder="Nome" id="nome" name="nome" value="{{ old('nome', $loja->nome) }}" required />

    <x-adm-input label="CEP" placeholder="CEP da loja" id="cep" name="cep" value="{{ old('cep', $loja->cep) }}" required onchange="pesquisacep(event)"/>

    <x-adm-input label="Logradouro" placeholder="Rua, Avenida, etc." id="logradouro" name="logradouro" value="{{ old('logradouro', $loja->logradouro) }}" required />

    <x-adm-input label="Número" placeholder="N° da loja" id="numero" name="numero" value="{{ old('numero', $loja->numero) }}"/>

    <x-adm-input label="Bairro" placeholder="Estado" id="bairro" name="bairro" value="{{ old('bairro', $loja->bairro) }}"/>

    <x-adm-input label="Cidade" placeholder="Estado" id="cidade" name="cidade" value="{{ old('cidade', $loja->cidade) }}"/>
            
    <x-adm-input label="Estado" placeholder="Estado" id="uf" name="uf" value="{{ old('uf', $loja->uf) }}" />

    <x-adm-input type="time" label="Hora de ínicio" placeholder="00:00" id="horario_inicio" name="horario_inicio" value="{{ old('horario_inicio', date('H:i', strtotime($loja->horario_inicio))) }}" required />
        
    <x-adm-input type="time" label="Hora de término" placeholder="00:00" id="horario_final" name="horario_final" value="{{ old('horario_final', date('H:i', strtotime($loja->horario_final))) }}" required />

    <x-adm-select-array label="É saida de entrega?" id="e_saida_entrega" name="e_saida_entrega" required>
        @foreach ([0 => 'Não', 1 => 'Sim'] as $key => $label)
            <option value="{{ $key }}" {{ old('status', $loja->e_saida_entrega == $key) ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </x-adm-select-array>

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
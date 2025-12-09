<h1 class="my-2 text-xl text-gray-500">Endereço</h1>

{{-- Nome --}}
<div class="flex flex-col mt-6">
    <x-mdc-text-field label="Nome" id="nome" name="nome" placeholder="Casa, Apto, Empresa" required
        value="{{ old('nome', $endereco->nome) }}" />
    @error('nome')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- CEP --}}
<div class="flex flex-col mt-6">
    <x-mdc-text-field label="Cep" id="cep" name="cep" placeholder="Informe o Cep" required
        value="{{ old('cep', $endereco->cep) }}" type="number" min="10000000" max="99999999" title="O CEP deve possuir 8 dígitos."
        onchange="eventPesquisarCep(event)" />
    @error('cep')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- Endereço --}}
<div class="flex flex-col mt-6" id="campo-logradouro">
    <x-mdc-text-field label="endereco" id="logradouro" name="logradouro" placeholder="Rua, Avenida" required
        value="{{ old('logradouro', $endereco->logradouro) }}" />
    @error('logradouro')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- Número --}}
<div class="flex flex-col mt-6">
    <x-mdc-text-field label="Número" id="numero" name="numero" placeholder="Número" required
        value="{{ old('numero', $endereco->numero) }}" />
    @error('numero')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- Complemento --}}
<div class="flex flex-col mt-6">
    <x-mdc-text-field label="Complemento" id="complemento" name="complemento"
        placeholder="Informações para chegar ao local" value="{{ old('complemento', $endereco->complemento) }}" />
    @error('complemento')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- Referencia --}}
<div class="flex flex-col mt-6">
    <v-textarea filled auto-grow label="Ponto de referência" rows="3" row-height="30" id="referencia" name="referencia"
        value="{{ old('referencia', $endereco->referencia) }}" hide-details></v-textarea>
    @error('referencia')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- Bairro --}}
<div class="flex flex-col mt-6" id="campo-bairro">
    <x-mdc-text-field label="Bairro" id="bairro" name="bairro" placeholder="Nome do bairro" required
        value="{{ old('bairro', $endereco->bairro) }}" />
    @error('bairro')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- Cidade --}}
<div class="flex flex-col mt-6" id="campo-cidade">
    <x-mdc-text-field label="Cidade" id="cidade" name="cidade" placeholder="Nome da cidade" required
        value="{{ old('cidade', $endereco->cidade) }}" />
    @error('cidade')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- UF --}}
<div class="flex flex-col mt-6" id="campo-uf">
    <x-mdc-text-field label="Estado" id="uf" name="uf" placeholder="UF do estado" required
        value="{{ old('uf', $endereco->uf) }}" />
    @error('uf')
        <x-alert-error>
            {{ $message }}
        </x-alert-error>
    @enderror
</div>

{{-- Contato só aparece na criação e edição de endereço dentro do CARRINHO --}}
@if (Request::route('cart'))
    <h1 class="mt-6 text-xl text-gray-500">Contato</h1>

    {{-- Telefone --}}
    <div class="flex flex-col mt-6">
        <x-mdc-text-field label="Telefone" id="telefone" name="telefone" placeholder="(00) 0000-0000 "
            value="{{ old('telefone', $cliente->telefone) }}"/>
        @error('telefone')
            <x-alert-error>
                {{ $message }}
            </x-alert-error>
        @enderror
    </div>

    {{-- Celular --}}
    <div class="flex flex-col mt-6">
        <x-mdc-text-field label="Celular" id="celular" name="celular" placeholder="(00) 00000-0000"
            value="{{ old('celular', $cliente->celular) }}" />
        @error('celular')
            <x-alert-error>
                {{ $message }}
            </x-alert-error>
        @enderror
    </div>
@endif


@push('scripts')
    <script>

        document.TROPICAL_CEP_VALIDO = false;

        document.addEventListener("DOMContentLoaded", function(event) {
            pesquisacep('{{ old("cep", $endereco->cep) }}');
        });

        document.addEventListener("DOMContentLoaded", function(event) {
            const submitButton = document.getElementById('submitButton');
            const form = document.getElementById('form-endereco');

            submitButton.addEventListener("click", function(event) {
                if(document.TROPICAL_CEP_VALIDO){
                    this.disabled = true;
                    form.submit();
                }else{
                    alert("Cep inválido! Por favor, alterar");
                }
            });
        });

        function eventPesquisarCep(event){
            pesquisacep(event.target.value);
        }

        function pesquisacep(value) {

            //Nova variável "cep" somente com dígitos.
            var cep = value.replace(/\D/g, '');

            //Verifica se campo cep possui valor informado.
            if (cep != "") {

                //Expressão regular para validar o CEP.
                var validacep = /^[0-9]{8}$/;

                //Valida o formato do CEP.
                if (validacep.test(cep)) {

                    //Preenche os campos com "..." enquanto consulta webservicevent.
                    document.getElementById("logradouro").value = "...";
                    $.getJSON("https://viacep.com.br/ws/" + cep + "/json/?callback=?", meu_callback);

                } //end if.
                else {
                    //cep é inválido.
                    limpa_formulário_cep();
                    event.target.classList.add('mdc-text-field--invalid');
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
                $('#logradouro').val(conteudo.logradouro);
                $('#bairro').val(conteudo.bairro);
                $('#cidade').val(conteudo.localidade);
                $('#uf').val(conteudo.uf);

                document.TROPICAL_CEP_VALIDO = true;

            } //end if.
            else {
                document.TROPICAL_CEP_VALIDO = false;
                //CEP não Encontrado.
                limpa_formulário_cep();
                $('#logradouro').val("CEP não encontrado.");
            }
        }

    </script>
@endpush

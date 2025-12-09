<x-adm-section-diviser>
    Pedido
</x-adm-section-diviser>
    
<div class="grid grid-cols-4 gap-4 m-5">

    <x-adm-input 
        label="Nº Pedido"
        id="pedido.id"
        name="pedido[id]"
        value="{{old('pedido.id', $pedido->id) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="Data Pedido"
        id="pedido.data_pedido"
        name="pedido[data_pedido]"
        value="{{old('pedido.data_pedido',  substr($pedido->data_pedido,0,10)) }}"
        type="date"
        readonly
        disabled
    />

    <x-adm-input 
        label="Data Prev. Entrega"
        id="pedido.data_prev_entrega"
        name="pedido[data_prev_entrega]"
        value="{{old('pedido.data_prev_entrega',  substr($pedido->data_prev_entrega,0,10)) }}"
        type="date"
        required
    />

    <x-adm-input 
        label="Data Finalizado"
        id="pedido.data_finalizado"
        name="pedido[data_finalizado]"
        value="{{old('pedido.data_finalizado',  substr($pedido->data_finalizado,0,10)) }}"
        type="date"
        onChange="getProxDiaUtil()"
        required
    />
    
    <x-adm-input 
        label="Qtde Itens"
        id="pedido.qtde"
        name="pedido[qtde]"
        value="{{old('pedido.qtde',  $pedido->pedidoitems->sum('quantidade')) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="Subtotal"
        id="pedido.subtotal"
        name="pedido[subtotal]"
        value="{{old('pedido.subtotal',  $pedido->subtotal) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="Desconto"
        id="pedido.desconto"
        name="pedido[desconto]"
        value="{{old('pedido.desconto',  $pedido->desconto) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="Taxa de Entrega"
        id="pedido.frete"
        name="pedido[frete]"
        value="{{old('pedido.frete',  $pedido->frete) }}"
        readonly
        disabled
    />

    <x-adm-input 
        label="Total"
        id="pedido.total"
        name="pedido[total]"
        value="{{old('pedido.total', $pedido->total) }}"
        readonly
        disabled
    />

    <x-adm-select-array 
        label="Status"
        id="pedido.status"
        name="pedido[status]"
        required
    >
        @foreach ($pedido::STATUS as $key => $label)
            <option value="{{$key}}"
                {{ ( $pedido->status == $key )? 'selected' : ''}}
            >{{$label}}</option>
        @endforeach
        
    </x-adm-select-array>
    
    <x-adm-input 
        label="Observações"
        id="pedido.observacoes"
        name="pedido[observacoes]"
        value="{{old('pedido.observacoes',  $pedido->observacoes) }}"
        readonly
        disabled
    />

    

</div>

<script>
    document.addEventListener("DOMContentLoaded", function(event) {
        let input = document.getElementById('pedido.data_prev_entrega')


        input.addEventListener("change", function(e){
            let inputFinalizado = document.getElementById('pedido.data_finalizado')

            axios.get('/adm/pedidos/prox_dia_util', {
                params: {
                    data:  e.target.value
                }
            })
            .then(function (response) {
                inputFinalizado.value = response.data.dataFinalizado
            })
            .catch(function(response){
                console.log(response)
            })

        });
    });
</script>
<template>
    <div>
        <!-- Div com os detalhes do valor total -->
        <div v-show="isOpen" class=" bg-white w-full p-4" ref="totalCarrinho">
            <div class="bg-white flex items-center">
                <p class="text-2xl text-primary">Resumo</p>
            </div>
            <!-- Total dos produtos no carrinho -->
            <div class="bg-white flex items-center ">
                <p class="text-xl text-gray-400">Produtos</p>
                <p class="ml-auto text-xl text-secondary">R$ {{subtotal}}</p>
            </div>
            <!-- Desconto setado no banco de dados para clientes em grupo de deposito -->
            <div v-if="desconto"  class="flex flex-col mb-2">
                <div class="bg-white flex items-center ">
                    <p class="text-xl text-gray-400">Desconto</p>
                    <p class="ml-auto text-xl text-secondary">R$ {{calculoDesconto}}</p>
                </div>
                <p class="text-secondary text-xs absolute mt-6">Grupo de depósito ({{desconto}})</p>
            </div>
            <!-- Frete fixo -->
            <div class="bg-white flex items-center ">
                <p class="text-xl text-gray-400">Taxa de Entrega</p>
                <p class="ml-auto text-xl text-secondary">R$ {{frete}}</p>
            </div>
        </div>

        <!-- Botão que mostra e esconde os detalhes do valor total -->
        <button 
            @click="toggle" 
            class="h-8 bg-white border-b border-gray-200 flex justify-center items-center font-bold text-xs w-full"
            :class="{'text-gray-400': !isOpen,'text-red-700': isOpen, 'border-t': isOpen}"
        >
            <i class="material-icons">{{icon}}</i>
            <p class="tracking-widest">{{label}}</p>
            <i class="material-icons">{{icon}}</i>
        </button>

        <!-- Div com o valor total calculado em um Computed -->
        <v-divider></v-divider>
        <div class="h-16 bg-white flex items-center px-4 py-2">
            <p class="text-2xl text-gray-400">Total:</p>
            <p class="ml-auto text-2xl text-secondary">R$ {{total}}</p>
        </div>
    </div>
</template>

<script>
export default {
    props:{
        subtotal: String,
        total: String,
        frete: String,
        calculoDesconto: String,
        desconto: String,
    },
    data(){
        return{
            isOpen: false,
        }
    },
    methods:{
        toggle(){
            return this.isOpen = !this.isOpen
        }
    },
    computed:{
        label(){
            if(this.isOpen){
                return 'FECHAR'
            }else{
                return 'DETALHES'
            }
        },
        icon(){
            if(this.isOpen){
                return 'arrow_drop_down'
            }else{
                return 'arrow_drop_up'
            }
        }
    }
}
</script>

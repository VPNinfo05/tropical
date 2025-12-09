
<template>
    <v-card class="mt-3" ref="item" opcao-nome>
        <div class="flex items-center px-2 py-3" v-bind:class="{'bg-gray-300': (item.status == 0)}">
            <span v-bind:class="{'text-gray-700': (item.status == 0)}">{{item.nome}} <span class="bold text-primary text-xs" v-show="item.status == 0">(Esgotado)</span> </span>
            <input type="hidden" :value="item.id" :name="`item[opcao][${item.id}][id]`">
            <input type="hidden" :value="item.nome" :name="`item[opcao][${item.id}][nome]`">
            <input type="hidden" :value="quantidade" :name="`item[opcao][${item.id}][quantidade]`">
            <!-- Botão de quantidade -->
            <div v-show="item.status == 1"  v-bind:class="{flex: (item.status == 1) }" class="ml-auto justify-content-center items-center w-28 flex-grow-0 text-center bg-primary rounded-full p-1 text-white top-bar-shadow z-20">
                <button :disabled="quantidade == 0" type="button" @click="remove" class="material-icons-outlined mr-auto disabled:opacity-25">remove</button>
                <input type="text" readonly class="bg-transparent text-white text-center w-8 cursor-default" v-model="quantidade">
                <button type="button" @click="add" class="material-icons-outlined ml-auto">add_circle</button>
            </div>

        </div>
    </v-card> 
</template>

<script>
export default {
    props: {
        item: Object,
        oldQuantidade: Number
    },
    data(){
        return {
            quantidade: this.oldQuantidade
        }
    },
    methods: {
        add(){
            this.quantidade++
            this.$root.$emit("add-subtotal", parseFloat(this.item.adicional));
        },
        remove(){
            if(this.quantidade > 0){
                this.quantidade--
                this.$root.$emit("remove-subtotal", parseFloat(this.item.adicional));
            }
        }
    }
}
</script>

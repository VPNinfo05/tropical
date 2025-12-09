<template>
    <div class="flex flex-col overflow-hidden h-full">
        <!-- Input Pesquisar -->
        <div class="flex px-4 py-2  bg-white border border-r-0 border-l-0 border-grey-200 items-center shadow-md z-20">
            <span class="text-xs text-gray-500 tracking-wider">Pesquisar:</span>
            <input v-model="search" type="text" class="ml-2 px-4 rounded-full border border-solid  border-gray-200 w-full h-8 text-xs text-gray-500">
        </div>
        <!-- Lista de opções -->
        <div class="flex flex-col flex-grow overflow-y-scroll bg-gray-200 p-4 h-full"> 
            <span class="text-sm text-gray-500 tracking-wider">Sabores</span>
            <!-- Component de card do item -->
            <v-card-item 
                :item="{'id': item.id, 'nome': item.elemento.nome, 'status': item.status }" 
                :old-quantidade="getQuantidadeItem(item.id, oldProduto)"
                v-for="(item,index) in filtered" 
                :key="index">
            </v-card-item>     
        </div>

    </div>
</template>

<script>
export default {
    props:{
        opcoes: Array,
        oldProduto: Array
    },
    data(){
        return{
            search: ""
        }
    },
    computed: {
        filtered(){
            return this.opcoes.filter(item =>{
                 return item.elemento.nome.toLowerCase().indexOf(this.search.toLowerCase()) > -1
            })
        }
    },
    methods: {
        getQuantidadeItem(id, cart){
            if(cart != undefined){
                for(var i=0; i<cart.length; i++) {
                    if(cart[i].id == id){
                        return cart[i].quantidade;
                    }
                }
            }
            return 0
        }
    }
}
</script>
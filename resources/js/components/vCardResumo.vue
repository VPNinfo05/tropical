<template>
<transition name="fade">
    <div class="card p-2">
        <!-- ID do item no banco de dados -->
        
        <div class="flex">
            <!-- URL da imagem do produto -->
            <img :src="imagem" :alt="item.name" class="w-14 h-14" @click="this.window.location=`/items/${item.id}`">

            <div class="flex flex-col ml-5 w-full">
                <div class="flex">
                        <!-- Nome do produto -->
                    <h1 class="text-sm font-bold">{{item.name}}</h1>
                    <!-- Botao de remover, chama função - axios -->
                    <button @click="removeCart(item.id)" class="material-icons-outlined mdc-icon-button text-red-600 ml-auto h-auto w-auto p-0" aria-label="Excluir">delete</button>
                </div>
                <div class="flex items-center">
                        <!-- Descrição do produto dentro da tag (Como slot) -->
                    <p class="text-xs mt-1 w-2/3">
                        <slot></slot>
                    </p>
                        <!-- Preço do produto -->
                    <span class="ml-auto mt-2  text-secondary text-sm font-bold">R$ {{total.toFixed(2)}}</span>
                    
                </div>
            </div>

        </div>
    </div>
</transition>
</template>

<script>
export default {
    props: {item: Object, imagem: String},
    computed: {
        total: function(){
            return this.item.quantity * this.item.price
        }
    },
    methods:{
        removeCart: function(id){
            var vm = this;
            axios.post('/carrinho/remove', {id: this.item.id })
            .then(function (response) {
               console.log(response);
               location.reload()
            })
            .catch(function (error) {
                console.log(error);
                alert(error)
            });
        }
    }
}
</script>

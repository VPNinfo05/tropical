<template>
    <v-btn @click="getItems()" plain dark block v-cloak class="h-full text-white">
        Adicionar
    </v-btn>
</template>

<script>
export default {
    props:{
        produtoInicial: Object,
        routeAdd: String,
        routeRedirect: String,
    },
    data(){
        return {
            produto: {
                id: this.produtoInicial.id,
                name: this.produtoInicial.nome,
                price: this.produtoInicial.preco,
                quantity: 0,
                attributes:{
                    items: [],
                }
            }
        }
    },
    methods: {
        addCart: function(){
            const that = this;

            axios.post(this.routeAdd, this.produto)
            .then(function (response) {
                window.location.href = that.routeRedirect;
            })
            .catch(function (error) {
                alert(error)
            });
        },
        getItems: function(){
            try {
                var tipo = document.getElementById('item.tipo').value

                if(tipo == "unico"){
                    try {
                        var opcao = document.getElementsByName(`item[opcao][${this.produto.id}][quantidade]`)[0]
                        var quantidade = opcao.value
                        this.produto.quantity = quantidade
                        
                    } catch (error) {
                        alert('if tipo = unico')
                    }

                }else{
                    try {
                        var items = Array.from(
                                document.querySelectorAll("div[opcao-nome]")
                            ).map(function(opcao, index, array){
                                return Array.from( opcao.querySelectorAll("input[name^='item[opcao]']"))
                                .reduce(function(anterior, elemento, index, arr){
                                        
                                        if( elemento.name.indexOf("[id]") > -1 )
                                            anterior.id = elemento.value;
            
                                        if( elemento.name.indexOf("[quantidade]") > -1 )
                                            anterior.quantidade = parseFloat(elemento.value);
                                        
                                        if( elemento.name.indexOf("[nome]") > -1 )
                                            anterior.nome = elemento.value;
                                        
                                        return anterior;
            
                                    },
                                {});
                            }).filter(function(elemento){
                                return elemento.quantidade > 0; // true ou false
                            });
                    } catch (error) {
                        alert('array.from')
                    }
                
                    this.produto.attributes.items = items;
                    var quantidade = items.reduce(function(anterior, atual, index, arr){
                        anterior += parseFloat(atual.quantidade);
                        return anterior;
                    }, 0);

                }

                if(quantidade > 0){
                    this.produto.quantity = quantidade 
                    this.addCart() 
                }else{
                    alert("é necessário escolher um produto para adicionar ao carrinho.")
                    return ''
                }
            } catch (error) {
                alert( error )
            }
        }
    }
}
</script>


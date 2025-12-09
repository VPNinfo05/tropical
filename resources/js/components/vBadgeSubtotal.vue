<template>
    <div class="flex flex-col text-right absolute right-0 pr-3" >
        <span class="text-xs tracking-wider leading-4">SUBTOTAL</span>
        <span class="text-xs tracking-wider truncate leading-4" ref="subtotal">
            R$ {{ subtotal_formatado }}
        </span>
    </div>
</template>

<script>
export default {
    props: {
        preco: Number,
        oldSubtotal: {
            type: Number,
            default: 0
        }
    },
    data(){
        return{
            subtotal: this.oldSubtotal
        }
    },
    created() {
        this.$root.$on('add-subtotal', this.addSubtotal);
        this.$root.$on('remove-subtotal', this.removeSubtotal);
    },
    beforeDestroy() {
        this.$root.$off('add-subtotal');
        this.$root.$off('remove-subtotal');
    },
    computed: {
        subtotal_formatado: function() {
            if(this.subtotal < 0){
                return "0,00"
            }else{
                return this.subtotal.toFixed(2).replace(".",",")
            }
        }
    },
    methods: {
        addSubtotal(adicional){
            // Código com adicional
            //this.subtotal += this.preco + adicional
            this.subtotal += this.preco
        },
        removeSubtotal(adicional){
            //  Código com adicional
            // this.subtotal -= this.preco + adicional
            this.subtotal -= this.preco
        }
    }
}
</script>

<style>

</style>
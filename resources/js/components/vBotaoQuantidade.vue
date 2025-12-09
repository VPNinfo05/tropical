<template>
    <div class="ml-auto flex justify-content-center items-center w-28 text-center  bg-primary rounded-full p-1 text-white">
        <button type="button" @click="remove" class="material-icons-outlined mr-auto">remove</button>
        <input type="text" readonly class="bg-transparent text-white text-center w-8 cursor-default" :value="quantidade" :name="`item[opcao][${opcaoId}][quantidade]`">
        <button type="button" @click="add" class="material-icons-outlined ml-auto">add_circle</button>
    </div>
</template>

<script>
export default {
    props: {
       opcaoId: Number,
    },
    data(){
        return{
            quantidade: 0
        }
    },
    methods: {
        add(){
            this.$root.$emit("add-subtotal", this.quantidade);
            console.log('message emit from child component')
            return this.quantidade++
        },
        remove(){
            return this.quantidade--
        }
    }
}
</script>

<style>

</style>


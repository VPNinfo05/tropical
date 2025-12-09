<template>
    <div class="grid grid-cols-4 gap-4 m-5">
        <button type="button" @click="addFormEndereco">Novo endereço</button>
        <div>
            <label class="block text-primary text-md" for="">Teste</label>
            <input type="text" class="w-full border border-solid border-primary rounded p-2 text-md">
        </div>
    </div>
</template>

<script>
export default {
    data(){
        return{
            quantidade: 0
        }
    },
    methods: {
        addFormEndereco(){
            return this.quantidade += 1
        }
    }
}
</script>

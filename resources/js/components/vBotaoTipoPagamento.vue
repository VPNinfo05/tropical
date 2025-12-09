<template>
    <div>
        <input 
            v-if="!readonly" 
            type="checkbox" 
            name="tipo_pagamento[]" 
            :value="pagamentoId" 
            class="opacity-0 h-px" 
            :checked="active"
        >
        <button class="mdc-button h-14 shadow-md w-full" type="button"
            :class="{ 'mdc-button--outlined': !active,  'mdc-button--raised': active || readonly}"
            @click="toggle"
        >
            <div class="mdc-button__ripple"></div>
            <i v-if="icon" class="material-icons mdc-button__icon" aria-hidden="true">{{icon}}</i>
            <span class="mdc-button__label">{{nome}}</span>
        </button>
    </div>
</template>

<script>
export default {
    props:{
        pagamentoId: Number,
        nome: String,
        icon: String,
        readonly: {
            type: Boolean,
            default: false
        }
    },
    data(){
        return{
            active: false,
        }
    },
    methods:{
        toggle(){
            this.active = !this.active
        }
    }
}
</script>

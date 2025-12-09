<template>

  <v-app class="app">
    <v-switch class="m-0" hide-details v-model="open" color="#018483" v-bind="$attrs" v-cloak>
      <template #label>
        <span class="ml-2">
          {{ open ? 'Aberto' : 'Fechado' }}
        </span>
      </template>
    </v-switch>
    <input type="hidden" :name="`status[${index}]`" :value="open ? 1 : 0">
  </v-app>
  
</template>

<script>
export default {
  inheritAttrs: false,

  props: ['isOpen', 'index'],

  data(){
    return {
      open: this.isOpen
    }
  }

}
</script>

<style>
  .v-application--wrap{
    min-height: auto !important;
  }
</style>
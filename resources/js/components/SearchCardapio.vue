<template>
  <div class="flex-grow-0 flex-shrink-0" data-app>
    <v-dialog
      v-model="dialog"
      max-width="600px"
    >
      <template v-slot:activator="{ on, attrs }">
        <button 
            class="material-icons mdc-top-app-bar__action-item mdc-icon-button" 
            aria-label="Pesquisar"
            v-bind="attrs"
            v-on="on"
        >
            search
        </button>
      </template>
      <v-card class="p-4">
        <form :action="searchUrl" method="GET">
            <input type="hidden" name="_token" :value="csrf">
            <v-text-field
                label="pesquisar"
                name="nome"
                id="nome"
                v-model="input"
                autocomplete="off"
            ></v-text-field>
            <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn
                color="blue darken-1"
                text
                @click="dialog = false"
            >
                Cancelar
            </v-btn>
            <v-btn
                color="blue darken-1"
                text
                type="submit"
            >
                Pesquisar
            </v-btn>
            </v-card-actions>
        </form>
      </v-card>
    </v-dialog>
  </div>
</template>

<script>
export default {
    props: 
    {
        csrf: String,
        searchUrl: String
    },
    data(){
        return{
            dialog: false,
            input: null
        }
    },
    watch:{
        dialog: function(val)
        {
            if(!val)
            {
                this.input = null
            }
        }
    }
}
</script>

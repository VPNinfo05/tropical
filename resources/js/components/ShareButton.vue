<template>
        <button
            class="material-icons mdc-top-app-bar__action-item mdc-icon-button"
            aria-label="Compartilhar"
            @click="shareWebsite()"
        > share
        </button>
</template>

<script>
export default {
    props: {
        homeUrl: String
    },
    methods:{
        shareWebsite(){
            console.log('Funcionando Perfeitamente!')
            if (navigator.share !== undefined) {
                navigator.share({
                    title: 'Sorveteria Tropical',
                    url: this.homeUrl,
                })
                .then(() => console.log('Successful share'))
                .catch((error) => console.log('Error sharing', error));
            }
        }
    }
}
</script>

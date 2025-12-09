<template>
    <div class="flex items-center p-2 mx-2">
        <i class="material-icons text-gray-500 mr-2" aria-hidden="true">info</i>
        <span class="text-sm text-gray-500">v{{version_app}}</span>
    </div>
    
</template>

<script>
    
    export default {
        props:{ version_app: String }
    }
</script>
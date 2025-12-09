@if(session('msg_error'))
    <v-alert class="bg-red-500 text-white" v-cloak>
        {{ session('msg_error') }}
    </v-alert>
@endif

@if(session('success'))
    <v-alert class="bg-primary text-white" v-cloak>
        {{ session('success') }}
    </v-alert>
@endif

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Tropical') }}</title>
    <link rel="icon" href="{{URL::asset('images/logo.png')}}">
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined" rel="stylesheet">
    <link href="{{ asset('css/adm.css') }}" rel="stylesheet">
    <!-- Bootstrap CSS -->
        
    <script src="{{ asset('js/adm.js') }}" defer></script>
  </head>
  <body>
    
    <div id="adm-home" class="flex flex-col">

        <div class="adm-bg-gradient-logo h-1">
        </div>

        <div>
          <img class="m-auto" src="{{asset('images/logo.png')}}" alt="Logo">
        </div>

        <div class="p-3 w-full md:w-1/2 lg:w-96 m-auto">
          
          @isset ($msg_error)
            <v-alert
              class="bg-red-500 text-white"
            >
              {{$msg_error}}

            </v-alert>
          @endisset

                <form class="border rounded border-green-500 p-3" action="{{route('adm.login')}}" method="POST">
                    @csrf
                    
                    <div class="p-3">
                            
                        <v-text-field 
                          :rules="rules.email"
                          label="E-mail"
                          hint="Informe seu E-mail"
                          id="email"
                          name="email"
                          value="{{old('email')}}"
                          required
                        ></v-text-field>
                        
                        @error('email')
                          <span class="text-red-500 text-sm"> {{$message}}</span>
                        @enderror
                    </div>


                    <div class="p-3">

                      <v-text-field 
                      :rules="rules.password"
                      label="Senha"
                      hint="Informe sua Senha"
                      id="password"
                      name="password"
                      :append-icon="showPassword? 'mdi-eye': 'mdi-eye-off'"
                      :type="showPassword? 'text' : 'password'"
                      @click:append="showPassword = !showPassword"
                      required
                    ></v-text-field>

                    @error('password')
                      <span class="text-red-500 text-sm"> {{$message}}</span>
                    @enderror              

                    </div>
                    
                    <div class="p-3">

                      <v-btn
                        elevation="2"
                        large
                        type="submit"
                        class="bg-primary text-white"
                        block
                      >Entrar</v-btn>

                    </div>
                    
                </form>
        </div>
        {{-- <div class="adm-ellipse-home">
          <img class="adm-picole-img-home" src="{{asset('images/picoles.png')}}" alt="">
        </div> --}}
</div>
    
</body>
</html>
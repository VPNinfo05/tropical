
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Tropical') }}</title>
    <link rel="icon" href="{{URL::asset('images/logo.png')}}">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/adm.css') }}" rel="stylesheet">
    <!-- Bootstrap CSS -->
        
    <script src="{{ asset('js/adm.js') }}" defer></script>
  </head>
  <body>
    
    <div id="adm" class="flex flex-row min-h-screen">
      
      <x-adm-nav-right/>

      <div class="flex-grow">
        
        <div class="flex flex-col adm-bg-gray h-full">

          <x-adm-nav-top />
          
          @yield('content')

        </div>
      
      </div>
      
    </div>
    @stack('scripts')
  </body>
</html>
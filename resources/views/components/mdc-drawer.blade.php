<aside class="mdc-drawer mdc-drawer--modal z-50">
    <div class="mdc-drawer__content">
        <nav class="mdc-list">

            @auth
                <a class="mdc-list-item" href="{{ route('cardapio') }}">
                    <span class="mdc-list-item__ripple"></span>
                    <span class="mdc-list-item__text">Olá {{ Auth::user()->first_name() }} </span>
                </a>
            @endauth

            <a class="mdc-list-item @if (Route::is('cardapio')) mdc-list-item--activated @endif" href="{{ route('cardapio') }}">
                <span class="mdc-list-item__ripple"></span>
                <i class="material-icons-outlined mdc-list-item__graphic" aria-hidden="true">home</i>
                <span class="mdc-list-item__text">Home</span>
            </a>

            {{-- <a class="mdc-list-item @if (Route::is('cardapio')) mdc-list-item--activated @endif" href="{{route('cardapio')}}" aria-current="page" tabindex="0">
          <span class="mdc-list-item__ripple"></span>
          <i class="material-icons-outlined mdc-list-item__graphic" aria-hidden="true">shopping_cart</i>
          <span class="mdc-list-item__text">Cardápio</span>
        </a> --}}

            @auth

                <a class="mdc-list-item @if (Route::is('users.show')) mdc-list-item--activated @endif" href="{{ route('users.show') }}">
                    <span class="mdc-list-item__ripple"></span>
                    <i class="material-icons mdc-list-item__graphic" aria-hidden="true">perm_identity</i>
                    <span class="mdc-list-item__text">Minha Conta</span>
                </a>
                <a class="mdc-list-item @if (Route::is('pedidos.index')) mdc-list-item--activated @endif" href="{{ route('pedidos.index') }}">
                    <span class="mdc-list-item__ripple"></span>
                    <i class="material-icons mdc-list-item__graphic" aria-hidden="true">list_alt</i>
                    <span class="mdc-list-item__text">Meus Pedidos</span>
                </a>

            @endauth

            <a class="mdc-list-item @if (Route::is('lojas.index')) mdc-list-item--activated @endif" href="{{ route('lojas.index') }}">
                <span class="mdc-list-item__ripple"></span>
                <i class="material-icons mdc-list-item__graphic" aria-hidden="true">pin_drop</i>
                <span class="mdc-list-item__text">Nossas Lojas</span>
            </a>

            @if (Auth::check())

                <a class="mdc-list-item" href="#" onclick="$('#formLogout').submit()">
                    <span class="mdc-list-item__ripple"></span>
                    <i class="material-icons mdc-list-item__graphic" aria-hidden="true">exit_to_app</i>
                    <span class="mdc-list-item__text">Sair</span>
                </a>

                <form id="formLogout" action="{{ route('logout') }}" method="post">
                    @csrf
                </form>

            @else

                <a class="mdc-list-item" href="{{ route('login') }}">
                    <span class="mdc-list-item__ripple"></span>
                    <i class="material-icons mdc-list-item__graphic" aria-hidden="true">exit_to_app</i>
                    <span class="mdc-list-item__text">Entrar</span>
                </a>

            @endif


        </nav>
    </div>
    <v-version-info :version_app="version_app" />
</aside>

<div class="mdc-drawer-scrim z-40"></div>

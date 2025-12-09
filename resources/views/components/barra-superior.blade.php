@props(['navegacao' => 'menu', 'titulo' => 'Título', 'route' => '#'])

<header class="mdc-top-app-bar mdc-top-app-bar--fixed top-bar-shadow z-30">
    <div class="mdc-top-app-bar__row">
        <section class="mdc-top-app-bar__section mdc-top-app-bar__section--align-start">

            {{-- Botões de navegação - lado esquerdo --}}
            @if($navegacao === 'menu')
                <button class="material-icons mdc-top-app-bar__navigation-icon mdc-icon-button" aria-label="Abrir menu">menu</button>
            @elseif($navegacao === 'voltar')
                <button class="material-icons mdc-icon-button" aria-label="Voltar" onclick="window.history.back();">arrow_back</button>
            @elseif($navegacao === 'route')
                <button class="material-icons mdc-icon-button" aria-label="Home" onclick="window.location='{{$route}}';">arrow_back</button>
            @endif

            {{-- Título da barra superior --}}
            <span class="mdc-top-app-bar__title pl-0">{{$titulo}}</span>

        </section>

        {{-- Botões - lado direito --}}
        <section class="mdc-top-app-bar__section mdc-top-app-bar__section--align-end" role="toolbar">
            {{$slot}}
        </section>

    </div>
</header>

{{-- Padding da barra fixa --}}
<div class="mdc-top-app-bar--fixed-adjust top-0"></div>
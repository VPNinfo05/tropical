@props(['titulo' => 'Tab', 'icone' => null, 'ativo' => false, 'link' => '#'])

<button onclick="location.href='{{$link}}'" class="mdc-tab {{$ativo? 'mdc-tab--active' : '' }}" role="tab" aria-selected="true" tabindex="0">
    <span class="mdc-tab__content">
        @if($icone)
            <span class="mdc-tab__icon material-icons" aria-hidden="true">{{$icone}}</span>
        @endif
        <span class="mdc-tab__text-label">{{$titulo}}</span>
    </span>
    <span class="mdc-tab-indicator {{$ativo? 'mdc-tab-indicator--active' : '' }} ">
        <span class="mdc-tab-indicator__content mdc-tab-indicator__content--underline"></span>
    </span>
    <span class="mdc-tab__ripple"></span>
</button>
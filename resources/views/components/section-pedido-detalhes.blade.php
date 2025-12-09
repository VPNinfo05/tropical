@props(['icon' => 'default'])

<div class="flex flex-col p-4">

    <div class="inline-flex align-text-top">
        <i class="text-primary material-icons-outlined w-6 h-6">
            {{$icon}}
        </i> 
        {{$header}}
    </div>
    {{-- col 1, 1 (Ícone)--}}

    {{-- col 1, 2 (Header) --}}
    <div class="flex flex-grow">

    </div>

    {{-- col 2, 1 (Espaçamento) --}}
    <div class="w-6 h-full"></div>

    {{-- col 2, 2 (Corpo) --}}
    <div class="flex flex-col flex-grow">
        {{$main}}
    </div>

</div>

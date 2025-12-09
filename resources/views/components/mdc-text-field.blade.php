@props(['label' => 'Hint text', 'class' => '', 'error' => null])

<label class="mdc-text-field mdc-text-field--filled w-full {{$class}} {{$error? 'mdc-text-field--invalid' : ''}}" data-mdc-auto-init="MDCTextField">
    <span class="mdc-text-field__ripple"></span>
    <span class="mdc-floating-label" id="my-label-id">{{$label}}</span>
    <input class="mdc-text-field__input" aria-labelledby="my-label-id" {{$attributes}}>
    <span class="mdc-line-ripple"></span>
</label>

@if(isset($error))
    <div class="mdc-text-field-helper-line">
        <div class="mdc-text-field-helper-text" id="my-helper-id" aria-hidden="true">{{$error}}</div>
    </div>
@endif



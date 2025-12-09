
@props(['label' => 'Hint text', 'class' => '', 'icon' => "none"]) 

<label class="mdc-text-field mdc-text-field--outlined {{$class}} {{ $icon!="none"? 'mdc-text-field--with-trailing-icon' : '' }}" data-mdc-auto-init="MDCTextField"> 
    <span class="mdc-notched-outline">
      <span class="mdc-notched-outline__leading"></span>
      <span class="mdc-notched-outline__notch">
        <span class="mdc-floating-label" id="my-label-id">{{$label}}</span>
      </span>
      <span class="mdc-notched-outline__trailing"></span>
    </span>
    <input type="text" class="mdc-text-field__input" aria-labelledby="my-label-id" {{$attributes}}>
    
    @if($icon!="none")
        <i class="material-icons mdc-text-field__icon mdc-text-field__icon--trailing" tabindex="0" role="button">{{$icon}}</i>
    @endif
</label>
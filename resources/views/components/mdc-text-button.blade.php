<button {{ $attributes->merge(['class' => 'mdc-button'])}}>
   <div class="mdc-button__ripple"></div>
   <span class="mdc-button__label">{{$slot}}</span>
</button>
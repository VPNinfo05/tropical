@props(["id" => "input", "label" => "Input", "type" => "text", "name" => "input", "value" => "", "placeholder" => "", 'disabled' => false])

@php

    $disabled_class = $disabled
        ? 'bg-gray-200 border-gray-700'
        : 'border-primary'

@endphp

<div>
    <label class="block text-primary text-sm tracking-wide font-medium" for="{{$id}}">
        
        {{$label}}

        @if( count( $attributes->filter(fn ($value, $key) => $key == 'required')->getAttributes() ) )
            <span class="text-red-500">*</span>
        @endif

    </label>

    <input type="{{$type}}"  {{ $attributes->merge(['class' => "w-full border focus:border-2 border-solid rounded-lg p-2 text-md placeholder-gray-400 $disabled_class"]) }} 
        name="{{$name}}" 
        id="{{$id}}" 
        aria-describedby="{{$id}}" 
        placeholder="{{$placeholder}}" 
        value="{{$value}}"
    >

    @error($name)
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror
    
</div>
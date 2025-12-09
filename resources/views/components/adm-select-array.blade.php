@props(["id" => "input", "label" => "Input", "name" => "input", "placeholder" => "" ])

<div>
    <label class="block text-primary text-md" for="{{$id}}">
        
        {{$label}}

        @if( count( $attributes->filter(fn ($v, $key) => $key == 'required')->getAttributes() ) )
            <span class="text-red-500">*</span>
        @endif

    </label>

    <select 
    {{ $attributes->merge(['class' => 'w-full  border border-solid border-primary rounded p-2 text-md']) }} 
        name="{{$name}}" 
        id="{{$id}}" 
        aria-describedby="{{$id}}" 
        placeholder="{{$placeholder}}" 
    >
        <option>Selecione {{$label}}</option>
                
        {{$slot}}

    </select>

    @error($name)
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
</div>
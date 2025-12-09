@props([
    'id' => null, 
    'nome' => null, 
    'logradouro' => null,
    'numero' => null,
    'complemento' => null,
    'bairro' => null,
    'cidade' => null,
    'cep' => null
])

<div  {{$attributes->merge(['class' => 'card w-full mt-5'])}}>
    <a class="flex" href="{{route('endereco.edit', ['endereco' => $id])}}">
        <div >
            <div class="mdc-touch-target-wrapper">
            <div class="mdc-radio mdc-radio--touch">
                <input class="mdc-radio__native-control" type="radio" id="endereco-{{$id}}" name="endereco_escolhido" value="{{$id}}">
                <div class="mdc-radio__background">
                    <div class="mdc-radio__outer-circle"></div>
                    <div class="mdc-radio__inner-circle"></div>
                </div>
                <div class="mdc-radio__ripple"></div>
            </div>
            </div>
        </div>
        <div class="flex flex-col py-3 w-full pr-3">
            <div class="flex">
                <span class="font-bold">{{$nome}}</span>
                <button type="submit" form="delete-{{$id}}" class="ml-auto">
                    <i class="material-icons-outlined  text-red-600">delete</i>
                </button>
            </div>
            <div class="flex-col mt-2">
                <p>{{$logradouro}}, {{$numero}}</p>
                <p>{{$complemento}}</p>
                <p>{{$bairro}}, {{$cidade}} - {{$cep}}</p>
            </div>
        </div>
    </a>
</div>


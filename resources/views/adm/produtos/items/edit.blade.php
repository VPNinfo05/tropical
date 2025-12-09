@extends('layouts.adm')

@section('content')

<div class="p-3">
        
        <x-adm-alerts />
        
        <form class="bg-white m-4 py-2" action="{{route('adm.produtos.items.update', ['produto' => $produto, 'item' => $item])}}" method="post">            
            @csrf
            @method('PUT')
                       
            @include('adm.produtos.items.form')            

            <div class="grid grid-cols-4 gap-4 m-5">
                <div>
                    <button class="bg-primary text-white rounded p-2 w-44" type="submit">Salvar</button>
                </div>
            </div>
            
        </form>
</div>
@endsection
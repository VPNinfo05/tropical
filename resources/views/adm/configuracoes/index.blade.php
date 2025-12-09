@extends('layouts.adm')

@section('content')

<div class="p-3">
    <div class="grid grid-cols-3 gap-4 m-2 p-5 max-w-screen-lg">

        <x-adm-config-card link="{{route('adm.configuracoes.rotas.index')}}" title="Pedido mínimo" icon="local_shipping" description="Valor mínimo de compra de acordo com a distância de entrega." />
        <x-adm-config-card link="{{route('adm.configuracoes.view_desconto_grupo_deposito')}}" title="Grupo depósito" icon="money_off" description="Percentual de desconto para o Grupo de Depósito." />
        <x-adm-config-card link="{{route('adm.configuracoes.lojas.index')}}" title="Lista de Lojas" icon="store" description="Configurações da lista de lojas cadastradas." />
        <x-adm-config-card link="{{route('adm.configuracoes.view_frete')}}" title="Valor Padrão da Taxa de Entrega" icon="attach_money" description="Configurações do valor da taxa de entrega para cliente básico." />
        <x-adm-config-card link="{{route('adm.configuracoes.categorias.index')}}" title="Lista de Categorias" icon="attach_money" description="Configurações das categorias de produtos App." />
        <x-adm-config-card link="{{route('adm.configuracoes.sabores.index')}}" title="Lista de Sabores" icon="attach_money" description="Configurações da lista de sabores disponíveis." />
        <x-adm-config-card link="{{route('adm.estoques.estoqueesteiras.index')}}" title="Esteiras para Estoque" icon="store" description="Configurações da lista de esteiras disponíveis para marcar a produção do estoque." />

    </div>
</div>

@endsection

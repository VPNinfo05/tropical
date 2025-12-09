<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Tropical') }}</title>
    <link rel="icon" href="{{ URL::asset('images/logo.png') }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style media="print">
        @page {
            size: auto;
            margin: 0;
        }

    </style>
    <style>
        #app {
            margin: 5mm 5mm 5mm 10mm;
        }

        #imprimir p {
            font-weight: bold;
        }

        #imprimir p>span {
            font-weight: normal;
        }

        #imprimir .print_esquerda,
        #imprimir .print_direita {
            float: left;
            width: 450px;
            height: 200px;
        }

        #update_valor_minimo {
            color: blue;
            font-size: 10px;
            float: right;
            margin-top: 10px;
            cursor: pointer;
        }

        table {
            margin: 0 0 1.5em;
            width: 100%;
            border-color: grey;
        }

        tr {
            border-bottom: 1px solid #eee;
        }

        th,
        td {
            border: 1px solid #eee;
        }

        th,
        td {
            border-top: 1px solid #eee !important;
        }
        #data_prev_entrega {
            float:right;
        }
    </style>

</head>

<body>
    <div id="app">

        <div id="imprimir">
            <div id="modelo">

                <div id="print_header">
                    <h3>Comprovante de entrega</h3>
                    <p>Cliente: <span id="pedido_cliente"> {{ $pedido->cliente->nome }} </span>&nbsp&nbsp&nbsp Número
                        do Pedido: <span id="pedido_codigo">{{ $pedido->id }}</span></p>
                    <p>Data: <span id="pedido_emissao">{{ $pedido->data_pedido_display() }}</span>&nbsp&nbsp&nbsp
                        Valor
                        Total: <span id="pedido_total">R$ {{ number_format($pedido->total, 2, ',', '.') }}</span>
                        <span id="data_prev_entrega"><strong>Data Entrega:</strong> {{ $pedido->data_prev_entrega_display() }}</span>
                    </p>
                </div>

                <div style="border-bottom: 1px dashed black;">
                </div>

                <div id="print_body">
                    <h3>Sorveteria Tropical</h3>

                    <div class="print_esquerda">
                        <p>Cliente: <span id="pedido_cliente">{{ $pedido->cliente->nome }} </span> </p>
                        <p>Endereço: <span id="cliente_endereco">{{ $pedido->endereco->logradouro }}</span>, <span
                                id="cliente_cpf">{{ $pedido->endereco->numero }} </span> </p>
                        <p>Complemento: <span id="cliente_email">{{ $pedido->endereco->complemento }}
                                Ref.:{{ $pedido->endereco->referencia }} </span> </p>
                        <p>CEP: <span id="cliente_cep">{{ $pedido->endereco->cep }} </span> </p>
                        <p>Bairro: <span id="cliente_bairro">{{ $pedido->endereco->bairro }} </span> </p>
                        <p>Cidade: <span id="cliente_cidade">{{ $pedido->endereco->cidade }} </span> </p>
                    </div>

                    <div class="print_direita">
                        <p>Fone: <span id="cliente_telefone">{{ $pedido->cliente->telefone }} </span>&nbsp&nbsp&nbsp
                            Celular: <span id="cliente_celular">{{ $pedido->cliente->celular }}</span></p>

                        <p> Taxa de Entrega:
                            <span id="pedido_frete">
                                R$ {{ number_format($pedido->frete, 2, ',', '.') }}
                            </span>
                        </p>
                        <p> Valor Bruto:
                            <span id="pedido_valor">
                                R$ {{ number_format($pedido->subtotal, 2, ',', '.') }}
                            </span>
                        </p>
                        <p> Desconto:
                            <span id="pedido_desconto">
                                R$ {{ number_format($pedido->desconto, 2, ',', '.') }}
                            </span>
                        </p>
                        <p> Valor a Pagar:
                            <span id="pedido_total">
                                R$ {{ number_format($pedido->total, 2, ',', '.') }}
                            </span>
                        </p>
                        <p> Formas de Pagamento:
                            <span id="pedido_pagamento">
                                {{ $pedido->pagamentos->reduce( fn($carry, $item) => $carry .= $item->tipopagamento->nome.'; ' ) }}
                            </span>
                        </p>
      
                        <br><br>
                    </div>

                    <div class="fixed-table-container" style="padding-bottom: 0px;">
                        <div class="fixed-table-header" style="display: none;">
                            <table></table>
                        </div>
                        <div class="fixed-table-body">

                            <table id="tableImprimir" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5%;" data-field="codigo">
                                            <div class="th-inner sortable both">Cod</div>
                                            <div class="fht-cell"></div>
                                        </th>
                                        <th style="width: 60%;" data-field="displayProdutos">
                                            <div class="th-inner sortable both">Produto</div>
                                            <div class="fht-cell"></div>
                                        </th>
                                        <th style="width: 15%" data-field="preco_unitario">
                                            <div class="th-inner sortable both">Preço Unit</div>
                                            <div class="fht-cell"></div>
                                        </th>
                                        <th style="width: 5%" data-field="qtde">
                                            <div class="th-inner sortable both">Qtd</div>
                                            <div class="fht-cell"></div>
                                        </th>
                                        <th style="width: 15%" data-field="total">
                                            <div class="th-inner sortable both">Valor Total</div>
                                            <div class="fht-cell"></div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($produtos as $produto)
                                        <tr data-index="{{ $produto->id }}">
                                            <td class="text-nowrap"
                                                style="width: 10px; padding-right: 1px; margin-right: 1px; ">
                                                {{ $produto->id }}</td>
                                            <td style="">
                                                {{ $produto->nome . ' ' }}

                                                @php
                                                    $quantidadeItems = 0;
                                                @endphp

                                                @foreach ($produto->pedidoitems as $pedidoitem)
                                                    
                                                    @if ($pedidoitem->item)
                                                        {{ $pedidoitem->item->elemento->nome }}   
                                                    @endif

                                                    <span class="text-red-600">
                                                        =
                                                        {{ number_format($pedidoitem->quantidade, 0) }}
                                                    </span>
                                                    @if (!$loop->last)
                                                        ;
                                                    @endif
                                                    @php
                                                        $quantidadeItems += number_format($pedidoitem->quantidade, 0);
                                                    @endphp
                                                @endforeach

                                            </td>
                                            <td style="">R$ {{ number_format($produto->pedidoitems->first()->preco_unitario, 2, ',', '.') }}</td>
                                            <td class="text-nowrap"
                                                style="width: 10px; padding-right: 1px; margin-right: 1px; ">
                                                {{ $quantidadeItems }}</td>
                                            <td style="">R$
                                                {{ number_format($quantidadeItems * $produto->pedidoitems->first()->preco_unitario, 2, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">Dados não encontrados</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="fixed-table-footer" style="display: none;">
                            <table>
                                <tbody>
                                    <tr></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="fixed-table-pagination" style="display: none;"></div>
                    </div>
                    <p> Observações:
                        <span id="pedido_total">
                            {{ $pedido->observacoes }}
                        </span>
                    </p>

                </div>
            </div>
        </div>
    </div>

    <body>

        <script type="text/javascript">
            window.print();

        </script>

</html>

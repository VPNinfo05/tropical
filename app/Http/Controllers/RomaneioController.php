<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RomaneioController extends Controller
{
    public function index(Request $request)
    {
        // Pega o ID do entregador se foi selecionado na tela
        $entregadorId = $request->input('id_entregador');

        // Busca os pedidos no banco
        $query = DB::table('pedidos')
            ->join('clientes', 'pedidos.cliente_id', '=', 'clientes.id')
            ->select(
                'pedidos.id as codigo',
                'clientes.nome',
                'clientes.endereco',
                'clientes.bairro',
                'pedidos.total',
                'pedidos.status',
                'pedidos.pagamento' // Adicionei pagamento pois é útil no romaneio
            )
            // Filtra apenas pedidos que fazem sentido para entrega
            ->whereIn('pedidos.status', ['Pronto', 'Saiu para entrega', 'Em Produção']);

        // Se o usuário filtrou por um entregador específico
        if ($entregadorId) {
            $query->where('pedidos.entregador_id', $entregadorId);
        }

        $pedidos = $query->get();

        // Retorna o JSON para o seu AngularJS
        return response()->json([
            'response' => [
                'valor' => $pedidos
            ]
        ]);
    }
}
<?php

namespace App\Http\Controllers\Adm;

use App\Http\Requests\Adm\SetDescontoGrupoDepositoRequest;
use App\Http\Requests\Adm\SetFreteRequest;
use App\Http\Controllers\Controller;
use App\Models\Configuracao;
use Illuminate\Http\Request;

class ConfiguracoesController extends Controller
{
    public function index()
    {
        return view('adm.configuracoes.index');
    }

    public function viewDescontoGrupoDeposito()
    {
        return view('adm.configuracoes.grupo_deposito', [
            'desconto' => ( $this->getConfiguracaoGrupoDeposito()->valor * 100)
        ]);
    }

    public function setDescontoGrupoDeposito(SetDescontoGrupoDepositoRequest $request)
    {
        try {
            $validated = $request->validated();
            $configuracao = $this->getConfiguracaoGrupoDeposito();
            $configuracao->update([
                'valor' => ($validated['desconto'] / 100)
            ]);
            return redirect()->route('adm.configuracoes.view_desconto_grupo_deposito')->with('success', 'Desconto atualizado com sucesso.');
        } catch (Exception $e) {
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    public function viewFrete()
    {
        return view('adm.configuracoes.frete', [
            'frete' => $this->getConfiguracaoFrete()->valor
        ]);
    }

    public function setFrete(SetFreteRequest $request)
    {
        try {
            $validated = $request->validated();
            $configuracao = $this->getConfiguracaoFrete();
            $configuracao->update([
                'valor' => $validated['frete']
            ]);
            return redirect()->route('adm.configuracoes.view_frete')->with('success', 'Frete atualizado com sucesso.');
        } catch (Exception $e) {
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    private function getConfiguracaoGrupoDeposito()
    {
        $configuracao = Configuracao::firstOrCreate(
            ['nome' => 'percentual_grupo_deposito'],
            ['tipo' => 'percentual', 'valor' => 0 ]
        );
        return $configuracao;
    }

    private function getConfiguracaoFrete()
    {
        $configuracao = Configuracao::firstOrCreate(
            ['nome' => 'frete'],
            ['tipo' => 'numerico', 'valor' => 0 ]
        );
        return $configuracao;
    }
}
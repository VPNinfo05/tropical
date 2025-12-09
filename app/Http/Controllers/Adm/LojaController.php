<?php

namespace App\Http\Controllers\Adm;

use App\Http\Requests\Adm\StoreLojaRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GoogleApi;
use App\Models\Loja;
use Exception;
use DB; 

class LojaController extends Controller
{

    public function index()
    {
        return view('adm.configuracoes.lojas.index', [
            'lojas' => Loja::paginate(15)
        ]);
    }

    public function create()
    {
        return view('adm.configuracoes.lojas.create', [
            'loja' => new Loja
        ]);
    }

    public function store(StoreLojaRequest $request)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();

            // Checa se existe outra loja como saida de entrega e desativa se houver
            $this->atualizaLojasComSaidaEntregaAtivo($validated['e_saida_entrega']);

            // Checa se o CEP é valido
            $this->verificaCepExiste($validated['cep']);

            $loja = Loja::create($validated);
            DB::commit();
            return redirect()->route('adm.configuracoes.lojas.edit', ['loja' => $loja]);
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    public function show(Loja $loja)
    {
        return redirect()->route('adm.configuracoes.lojas.edit', ['loja' => $loja]);
    }

    public function edit(Loja $loja)
    {
        return view('adm.configuracoes.lojas.edit', [
            'loja' => $loja
        ]);
    }

    public function update(StoreLojaRequest $request, Loja $loja)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();

            // Checa se existe outra loja como saida de entrega e desativa se houver
            $this->atualizaLojasComSaidaEntregaAtivo($validated['e_saida_entrega']);

            // Checa se o CEP é valido
            $this->verificaCepExiste($validated['cep']);

            $loja->update($validated);
            DB::commit();
            return redirect()->route('adm.configuracoes.lojas.edit', ['loja' => $loja]);
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    private function verificaCepExiste(string $cep = "")
    {
        $googleApi = new GoogleApi;
        $resultado = $googleApi->consultar_correios_cep("", $cep);
        if($resultado != true)
        {
            throw new Exception("Cep não existe.");
        }
    }

    private function atualizaLojasComSaidaEntregaAtivo(bool $saidaEntrega = false)
    {
        if($saidaEntrega)
        {
            Loja::where('e_saida_entrega', true)->update([
                'e_saida_entrega' => false
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers\Adm;

use App\Http\Requests\Adm\StoreValorminimorotaRequest;
use App\Http\Controllers\Controller;
use App\Models\Valorminimorota;
use Illuminate\Http\Request;
use Exception; 

class ValorminimorotaController extends Controller
{
    public function index()
    {
        return view('adm.configuracoes.rotas.index', [
            'rotas' => Valorminimorota::orderBy('km_inicio')->paginate(15)
        ]);
    }

    public function create()
    {
        return view('adm.configuracoes.rotas.create', [
            'valorminimorota' => new Valorminimorota
        ]);
    }

    public function store(StoreValorminimorotaRequest $request)
    {
        try {
            $validated = $request->validated();
            $this->verificaFaixaRotaExiste($validated['km_inicio'], $validated['km_final']);
            $valorminimorota = Valorminimorota::create($validated);
            return redirect()->route('adm.configuracoes.rotas.edit', ['valorminimorota' => $valorminimorota])->with('success', 'Criado com sucesso.');
        } catch (Exception $e) {
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    public function show(Valorminimorota $valorminimorota)
    {
        return redirect()->route('adm.configuracoes.rotas.edit', [
            'valorminimorota' => $valorminimorota
        ]);
    }

    public function edit(Valorminimorota $valorminimorota)
    {
        return view('adm.configuracoes.rotas.edit', [
            'valorminimorota' => $valorminimorota
        ]);
    }

    public function update(StoreValorminimorotaRequest $request, Valorminimorota $valorminimorota)
    {
        try {
            $validated = $request->validated();
            $this->verificaFaixaRotaExiste($validated['km_inicio'], $validated['km_final'], true, $valorminimorota->id);
            $valorminimorota->update($validated);
            return redirect()->route('adm.configuracoes.rotas.edit', ['valorminimorota' => $valorminimorota])->with('success', 'Atualizado com sucesso.');;
        } catch (Exception $e) {
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    private function verificaFaixaRotaExiste(int $kmInicio = 0, int $kmFinal = 0, bool $update = false, int $id = null)
    {
        $rotas = Valorminimorota::where('km_inicio', '<=', $kmInicio)
            ->where('km_final', '>=', $kmInicio)
            ->orWhere('km_inicio', '<=', $kmFinal)
            ->where('km_final', '>=', $kmFinal)
            ->get();
        if($update)
        {
            $rotas = $rotas->except($id);
        }
        if($rotas->count() > 0)
        { 
            throw New Exception ('Distância entre rotas entra em conflito com rotas já existentes.'); 
        }
    }
}

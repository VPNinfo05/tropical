<?php

namespace App\Http\Controllers\Adm\Estoque;

use App\Http\Controllers\Controller;
use App\Http\Requests\Adm\StoreEstoqueEsteiraRequest;
use App\Http\Requests\Adm\UpdateEstoqueEsteiraRequest;
use App\Models\EstoqueEsteira;
use Exception;
use Illuminate\Support\Facades\DB;

class EstoqueEsteiraController extends Controller
{

    public function index()
    {
        return view('adm.estoques.estoqueesteiras.index', [
            'estoqueesteiras' => EstoqueEsteira::paginate(15)
        ]);
    }

    public function create()
    {
        return view('adm.estoques.estoqueesteiras.create', [
            'estoqueesteira' => new EstoqueEsteira
        ]);
    }

    public function store(StoreEstoqueEsteiraRequest $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $validated["hostname"] = strtoupper($validated["hostname"]);

            $estoqueesteira = EstoqueEsteira::create($validated);

            DB::commit();

            return redirect()->route('adm.estoques.estoqueesteiras.edit', ['estoqueesteira' => $estoqueesteira])->with('success', 'Item criado com sucesso!');;

        } catch (Exception $e) {

            DB::rollback();
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    public function show(EstoqueEsteira $estoqueesteira)
    {
        return redirect()->route('adm.estoques.estoqueesteiras.edit', ['estoqueesteira' => $estoqueesteira]);
    }

    public function edit(EstoqueEsteira $estoqueesteira)
    {
        return view('adm.estoques.estoqueesteiras.edit', [
            'estoqueesteira' => $estoqueesteira
        ]);
    }

    public function update(UpdateEstoqueEsteiraRequest $request, EstoqueEsteira $estoqueesteira)
    {
        try {

            DB::beginTransaction();

            $validated = $request->validated();
            $validated["hostname"] = strtoupper($validated["hostname"]);

            $estoqueesteira->update($validated);

            DB::commit();
            return redirect()->route('adm.estoques.estoqueesteiras.edit', ['estoqueesteira' => $estoqueesteira])->with('success', 'Item atualizado com sucesso!');;
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('msg_error', $e->getMessage())->withInput();
        }
    }

    public function destroy(EstoqueEsteira $estoqueesteira)
    {

        try{

            DB::beginTransaction();

            $estoqueesteira->delete();

            DB::commit();

            return redirect()->route('adm.estoques.estoqueesteiras.index')->with('success', 'Item deletado com sucesso!');

        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao deletar o item!');
        }

    }

}

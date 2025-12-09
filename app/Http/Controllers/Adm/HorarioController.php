<?php

namespace App\Http\Controllers\Adm;

use App\Models\Loja;
use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHorarioRequest;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Loja $loja)
    {
        return view('adm.configuracoes.lojas.horarios.index', [
            'loja'     => $loja,
            'horarios' => $loja->horarios
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreHorarioRequest $request, Loja $loja)
    {
        try {
            DB::beginTransaction();
            for ($i = 0; $i <= 6; $i++) {
                $horario = $loja->horarios->firstWhere('dia_da_semana', $i);

                $horario->update([
                    'status'      => $request->status[$i],
                    'hora_inicio' => $request->hora_inicio[$i],
                    'hora_final'  => $request->hora_final[$i],
                ]);
            }
            DB::commit();
            return redirect()->back()->with('success', 'Horários atualizados com sucesso.')->withInput();
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->back()->with('msg_error', $th->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Horario  $horario
     * @return \Illuminate\Http\Response
     */
    public function show(Horario $horario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Horario  $horario
     * @return \Illuminate\Http\Response
     */
    public function edit(Horario $horario)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Horario  $horario
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Horario $horario)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Horario  $horario
     * @return \Illuminate\Http\Response
     */
    public function destroy(Horario $horario)
    {
        //
    }
}

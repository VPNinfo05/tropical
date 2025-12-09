<?php

namespace App\Http\Controllers\Adm;

use App\Http\Controllers\Controller;
use App\Http\Requests\Adm\StoreClienteEnderecoRequest;
use App\Models\Cliente;
use App\Models\Endereco;
use App\Models\User;
use Illuminate\Http\Request;
use DB;

class ClienteEnderecoController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Cliente $cliente)
    {
        return view('adm.clientes.enderecos.create', [
            'endereco' => new Endereco,
            'cliente' => $cliente
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreClienteEnderecoRequest $request, Cliente $cliente)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            Endereco::create([
                'user_id'     => $cliente->user->id,
                'nome'        => $validated['nome'],
                'logradouro'  => $validated['logradouro'],
                'numero'      => $validated['numero'],
                'bairro'      => $validated['bairro'],
                'cidade'      => $validated['cidade'],
                'uf'          => $validated['uf'],
                'cep'         => $validated['cep'],
                'complemento' => $validated['complemento'],
                'status'      => 1,
            ]);
            DB::commit();
            return redirect()->route('adm.clientes.edit', ['cliente' => $cliente]);
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar Endereço!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Endereco  $endereco
     * @return \Illuminate\Http\Response
     */
    public function show(Endereco $endereco)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Endereco  $endereco
     * @return \Illuminate\Http\Response
     */
    public function edit(Cliente $cliente, Endereco $endereco)
    {
        return view('adm.clientes.enderecos.edit', [
            'endereco' => $endereco,
            'cliente' => $cliente
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Endereco  $endereco
     * @return \Illuminate\Http\Response
     */
    public function update(StoreClienteEnderecoRequest $request, Cliente $cliente, Endereco $endereco)
    {
        try {
            $validated = $request->validated();
            DB::beginTransaction();
            $endereco->update([
                'nome'        => $validated['nome'],
                'logradouro'  => $validated['logradouro'],
                'numero'      => $validated['numero'],
                'bairro'      => $validated['bairro'],
                'cidade'      => $validated['cidade'],
                'uf'          => $validated['uf'],
                'cep'         => $validated['cep'],
                'complemento' => $validated['complemento'],
                'status'      => $validated['status'],
            ]);
            DB::commit();
            return redirect()->route('adm.clientes.edit', ['cliente' => $cliente]);
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao atualizar Endereço!');
        }
    }

    public function destroy(Cliente $cliente, Endereco $endereco)
    {
        //
    }
}

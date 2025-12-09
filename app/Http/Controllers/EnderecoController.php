<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use App\Models\Cliente;
use App\Models\Endereco;
use Illuminate\Http\Request;
use App\Services\ValorMinimo;
use App\Http\Requests\EnderecoRequest;

class EnderecoController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Endereco::class, 'endereco');
    }

    public function index()
    {
        return view('enderecos.index', [
            'enderecos' => Auth::user()->enderecos
                ->where('status', 1)
                ->each( fn($item) => $item['valor_minimo'] = ( new ValorMinimo($item->cep))() )
        ]);
    }
    public function create()
    {
        return view('enderecos.create', [
            'endereco' => new Endereco,
            'cliente' => Auth::user()->cliente
        ]);
    }
    public function store(EnderecoRequest $request)
    {
        $validated = $request->validated();
        try {
            DB::beginTransaction();
            $endereco = Endereco::create([
                'user_id'     => Auth::user()->id,
                'nome'        => $validated['nome'],
                'cep'         => $validated['cep'],
                'logradouro'  => $validated['logradouro'],
                'complemento' => $validated['complemento'],
                'referencia'  => $validated['referencia'],
                'numero'      => $validated['numero'],
                'bairro'      => $validated['bairro'],
                'cidade'      => $validated['cidade'],
                'uf'          => $validated['uf'],
                'status'      => 1,
            ]);
            if(array_key_exists('telefone', $validated))
            {
                Auth::user()->cliente->update([
                    'telefone' => $validated['telefone'],
                    'celular'  => $validated['celular']
                ]);
            }
            DB::commit();
            return ($request->input('cart'))
                ? redirect()->route('cart.entrega.index')
                : redirect()->route('endereco.index');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e);
        }
    
        
    }
    public function edit(Endereco $endereco)
    {
        return view('enderecos.edit', [
            'endereco' => $endereco,
            'cliente' => Auth::user()->cliente
        ]);
    }
    public function update(EnderecoRequest $request, Endereco $endereco)
    {
        $validated = $request->validated();
        try {
            DB::beginTransaction();
            $endereco->update([
                'nome'        => $validated['nome'],
                'cep'         => $validated['cep'],
                'logradouro'  => $validated['logradouro'],
                'complemento' => $validated['complemento'],
                'referencia'  => $validated['referencia'],
                'numero'      => $validated['numero'],
                'bairro'      => $validated['bairro'],
                'cidade'      => $validated['cidade'],
                'uf'          => $validated['uf'],
            ]);
            if(array_key_exists('telefone', $validated))
            {
                Auth::user()->cliente->update([
                    'telefone' => $validated['telefone'],
                    'celular'  => $validated['celular']
                ]);
            }
            DB::commit();
            return ($request->input('cart'))
                ? redirect()->route('cart.entrega.index')
                : redirect()->route('endereco.index');
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withError($e);
        }
    }
    public function destroy(Endereco $endereco)
    {
        try {
            $endereco->status = 0;
            $endereco->save();
            return back();
        } catch (Exception $e) {
            return back()->withError($e);
        }
    }
}

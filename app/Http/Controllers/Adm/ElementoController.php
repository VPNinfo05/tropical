<?php

namespace App\Http\Controllers\Adm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Elemento;
use App\Http\Requests\Adm\SaboresRequest;
use DB;

class ElementoController extends Controller
{
    public function index()
    {
        $elementos = Elemento::search()->paginate();

        return view('adm.configuracoes.elementos.index', compact('elementos'));
    }

    public function create()
    {
        return view('adm.configuracoes.elementos.create',[
            'elemento'   =>  new Elemento,
        ]);
    }
    
    public function store(SaboresRequest $request)
    {
        try{
            
            DB::beginTransaction();

            Elemento::create($request->all());
            
            DB::commit();
  
            return redirect()->route('adm.configuracoes.sabores.index')->with('success', 'Sabor criado com sucesso!');

        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar sabor!');
        }
            
    }

    public function edit(Elemento $elemento)
    {
        return view('adm.configuracoes.elementos.edit', [
            'elemento'  =>  $elemento,
        ]);
    }

    public function show(Elemento $elemento)
    {
        return redirect()->route('adm.configuracoes.sabores.edit', ['elemento' => $elemento]); 
    }

    public function update(SaboresRequest $request, Elemento $elemento)
    {   
        try{

            DB::beginTransaction();

            $elemento->update($request->validated());
            
            DB::commit();

            return back()->with('success', 'Sabor criado com sucesso!');

        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar sabor!');
        }
    }

    public function destroy(Elemento $elemento)
    {

        try{

            DB::beginTransaction();
            
            $elemento->delete();
            
            DB::commit();

            return redirect()->route('adm.configuracoes.sabores.index')->with('success', 'Sabor deletado com sucesso!');
            
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar sabor!');
        }
        
    }
}
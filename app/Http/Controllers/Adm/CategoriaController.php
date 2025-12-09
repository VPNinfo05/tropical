<?php

namespace App\Http\Controllers\Adm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Categoria;
use App\Http\Requests\Adm\CategoriaRequest;
use App\Services\TrocarOrdem;
use Exception;
use DB;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categorias = Categoria::search()->orderBy('ordem')->paginate();
        
        return view('adm.configuracoes.categorias.index',compact('categorias'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('adm.configuracoes.categorias.create',[
            'categoria'    =>  new Categoria,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoriaRequest $request)
    {
        try{
            
            DB::beginTransaction();
                        
            Categoria::create($request->all());

            DB::commit();
    
            return redirect()->route('adm.configuracoes.categorias.index')->with('success', 'Categoria criado com sucesso!');

        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao criar categoria! '.$e->getMessage());
        }
            
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Categoria $categoria)
    {
        return view('adm.configuracoes.categorias.edit', [
           'categoria'  =>  $categoria,
        ]);
    }

    public function show(Categoria $categoria)
    {
        return redirect()->route('adm.configuracoes.categorias.edit', ['categoria' => $categoria]); 
    }

    public function update(CategoriaRequest $request, Categoria $categoria)
    {
        try{

            DB::beginTransaction();

            $validated = $request->validated();

            $categoria->update($validated);
            
            DB::commit();

            return back()->with('success', 'Categoria criado com sucesso!');

        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao atualizar categoria! '.$e->getMessage());
        }

    }

    
    public function destroy(Categoria $categoria)
    {
        try{

            DB::beginTransaction();
            
            $categoria->delete();
            
            DB::commit();

            return redirect()->route('adm.configuracoes.categorias.index')->with('success', 'Categoria deletado com sucesso!');
            
        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('msg_error', 'Falha ao deletar categoria! '.$e->getMessage());
        }
    }
}
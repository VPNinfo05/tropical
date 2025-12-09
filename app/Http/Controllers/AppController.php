<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppController extends Controller
{
  public function carrinho()
  {
      return view('carrinho');
  }
  public function entrega(CartRequest $request)
  {
    if($request->exists('observacoes') == false)
    {
        return redirect()->back()->withInput();
    }
    $validated = $request->validated();
    Cache::put('observacoes', $validated('observacoes'));
    return view('pedido.entrega', [
        'enderecos' => Auth::user()->enderecos->where('status', 1) 
    ]);
  }
  public function pagamento(Request $request)
  {
        return view('pedido.pagamento', [
          'endereco' => Auth::user()->enderecos->where('id', $request->input('endereco_escolhido'))->first() ,
          'tipospagamento' => Tipopagamento::all()
          ]);
  }

}
<?php

namespace App\Http\Controllers;

use Cart;
use Exception;
use App\Models\Produto;
use Illuminate\Http\Request;

class CartItemsController extends Controller
{
    public function store(Request $request)
    {
        try{
            $id = $request->input('id');    

            if( Cart::get($id) ) {
                Cart::remove($id);
            }

            Cart::add( $request->all() )
                ->associate( Produto::find($id) );

            return response()->json([
                'processo' => true,
                'msg'      => 'Adicionado com Sucesso!',
            ]);
        }catch(Exception $e){
            return response()->json([
                'processo' => false,
                'msg'      => 'Falha ao atualizar carrinho.',
                'error'    => $e->getMessage(),
            ]);
        }
    }

    public function destroy($cart)
    {
        try {
            if( Cart::getContent($cart) == null ){
                new Exception ('Produto não encontrado!');
            }

            Cart::remove($cart);

            return redirect()->route('cart.index');
        } catch(Exception $e) {
            return redirect()->back()->withErrors($e)->withInput();
        }
    }
}

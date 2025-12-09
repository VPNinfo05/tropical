<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\CartItemsController;
use App\Http\Controllers\PagamentoController;

Route::prefix('carrinho')->name('cart.')->group(function(){

    Route::middleware(['set-frete', 'set-grupo-deposito'])->group(function () {

        Route::resource('/', CartController::class)
            ->only(['index', 'store', 'destroy']);
    
        Route::middleware(['auth', 'cart', 'telefone.required'])->group(function () {
    
            Route::resource('/entrega', EntregaController::class )
                ->only(['index', 'store']);
    
            Route::resource('/pagamento', PagamentoController::class)
                ->only(['index']);

        });

    });

    Route::resource('/items', CartItemsController::class)
        ->only(['store', 'destroy']);
        
});

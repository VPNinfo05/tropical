<?php

use Illuminate\Support\Facades\Route;

Route::get('/adm', ['App\Http\Controllers\Auth\AdmLoginController', 'index'])->name('adm.index');
Route::post('/adm', ['App\Http\Controllers\Auth\AdmLoginController', 'login'])->name('adm.login');

Route::prefix('adm')->middleware('auth.adm')->group(function () {


    Route::get('/home', ['App\Http\Controllers\Adm\HomeController', 'index'])->name('adm.home');


    Route::get('pedidos/prox_dia_util', ['App\Http\Controllers\Adm\PedidoController', 'proxDiaUtil'])->name('adm.pedidos.prox_dia_util');
    Route::get('pedidos/{pedido}/impressao', ['App\Http\Controllers\Adm\PedidoController', 'impressao'])->name('adm.pedidos.impressao');
    Route::resource('pedidos', 'App\Http\Controllers\Adm\PedidoController', ['as' => 'adm'])->only([
        'index', 'show', 'edit', 'update'
    ]);

    Route::resource('clientes', 'App\Http\Controllers\Adm\ClienteController', ['as' => 'adm']);
    Route::resource('clientes.enderecos', 'App\Http\Controllers\Adm\ClienteEnderecoController', ['as' => 'adm'])->only([
        'create', 'store', 'edit', 'update'
    ]);
    Route::resource('produtos', 'App\Http\Controllers\Adm\ProdutoController', ['as' => 'adm']);
    Route::resource('produtos.items', 'App\Http\Controllers\Adm\ProdutoItemController', ['as' => 'adm'])->only([
        'create', 'store', 'edit', 'update'
    ]);


    Route::resource('users', 'App\Http\Controllers\Adm\UserController', ['as' => 'adm']);

    Route::prefix('configuracoes')->group(function () {

        Route::get('/', ['App\Http\Controllers\Adm\ConfiguracoesController', 'index'], ['as' => 'adm'])->name('adm.configuracoes.index');
        // Grupo de depósito
        Route::get('/grupo_deposito', ['App\Http\Controllers\Adm\ConfiguracoesController', 'viewDescontoGrupoDeposito'], ['as' => 'adm'])->name('adm.configuracoes.view_desconto_grupo_deposito');
        Route::put('/set_grupo_deposito', ['App\Http\Controllers\Adm\ConfiguracoesController', 'setDescontoGrupoDeposito'], ['as' => 'adm'])->name('adm.configuracoes.set_desconto_grupo_deposito');
        // Frete fixo
        Route::get('/frete', ['App\Http\Controllers\Adm\ConfiguracoesController', 'viewFrete'], ['as' => 'adm'])->name('adm.configuracoes.view_frete');
        Route::put('/set_frete', ['App\Http\Controllers\Adm\ConfiguracoesController', 'setFrete'], ['as' => 'adm'])->name('adm.configuracoes.set_frete');

        Route::resource('sabores', 'App\Http\Controllers\Adm\ElementoController', ['as' => 'adm.configuracoes'])->parameters(['sabores' => 'elemento']);

        Route::resource('categorias', 'App\Http\Controllers\Adm\CategoriaController', ['as' => 'adm.configuracoes']);

        Route::resource('lojas', 'App\Http\Controllers\Adm\LojaController', ['as' => 'adm.configuracoes'])
            ->except(['destroy']);

        Route::resource('lojas.horarios', 'App\Http\Controllers\Adm\HorarioController', ['as' => 'adm.configuracoes'])
            ->only(['index', 'store']);

        Route::resource('rotas', 'App\Http\Controllers\Adm\ValorminimorotaController', ['as' => 'adm.configuracoes'])
            ->parameters(['rotas' => 'valorminimorota'])
            ->except(['destroy']);
    });

    Route::prefix('estoques')->group(function () {


        Route::resource('estoqueesteiras', 'App\Http\Controllers\Adm\Estoque\EstoqueEsteiraController', ['as' => 'adm.estoques']);

        Route::get('/', ['App\Http\Controllers\Adm\Estoque\HomeController', 'index'])->name('adm.estoques.index');
        Route::get('/create', ['App\Http\Controllers\Adm\Estoque\HomeController', 'create'])->name('adm.estoques.create');
        Route::post('/', ['App\Http\Controllers\Adm\Estoque\HomeController', 'store'])->name('adm.estoques.store');
        Route::get('/{estoqueperiodo}', ['App\Http\Controllers\Adm\Estoque\HomeController', 'edit'])->name('adm.estoques.edit');
        Route::put('/{estoqueperiodo}', ['App\Http\Controllers\Adm\Estoque\HomeController', 'update'])->name('adm.estoques.update');

    });
});

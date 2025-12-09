<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LojaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\EnderecoController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::get('/politicaprivacidade', function(){
    return view('politica_privacidade');
})->name('politicaprivacidade');

Route::get('/exclusaodados', function(){
    return view('exclusao_dados');
})->name('exclusaodados');

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::post('/', [HomeController::class, 'contato'])->name('contato');

Route::get('/home', [HomeController::class, 'home'])->name('home');

Route::get('/nossas_lojas', [LojaController::class, 'index'])->name('lojas.index');
Route::get('/nossas_lojas/{loja}', [LojaController::class, 'show'])->name('lojas.show');

// Página principal, listagem de todos os produtos
Route::get('/cardapio', [HomeController::class, 'cardapio'])->name('cardapio');
Route::get('/pesquisar_produtos', [HomeController::class, 'searchProduto'])->name('search_produto');
// Show do produto = página para selecionar itens e adicionar ao carrinho.
Route::resource('produtos', ProdutoController::class)->only([
    'show'
]);

Route::get('/auth/email', ['App\Http\Controllers\Auth\LoginController', 'loginbyemail'])->name('auth.login.email');
Route::get('/auth/social/{driver}', ['App\Http\Controllers\Auth\SocialLoginController', 'redirect_social_media'])->name('auth.login.social');
Route::get('/auth/social/callback/{driver}', ['App\Http\Controllers\Auth\SocialLoginController', 'callback_social_media'])->name('auth.callback.social');

Route::middleware('auth')->group(function () {

    Route::get('minha_conta', [UserController::class, 'show'])->name('users.show');
    Route::get('minha_conta/alterar_cadastro', [UserController::class, 'edit'])->name('users.edit');
    Route::put('minha_conta/update_cadastro', [UserController::class, 'update'])->name('users.update');
    Route::get('minha_conta/alterar_senha', [UserController::class, 'editPassword'])->name('users.edit_password');
    Route::put('minha_conta/update_senha', [UserController::class, 'updatePassword'])->name('users.update_password');
    
    // Index do endereço é a rota carrinho/entrega
    Route::get('endereco/create/{cart?}', [EnderecoController::class, 'create'])->name('endereco.create');
    Route::get('endereco/{endereco}/edit/{cart?}', [EnderecoController::class, 'edit'])->name('endereco.edit');
    Route::resource('endereco', EnderecoController::class)->except([
        'create', 'edit', 'show'
    ]);    

    // Pedido.resumo = relação de items do pedido 
    Route::resource('pedidos', PedidoController::class)->only([
        'index', 'show', 'store'
        ]);
    Route::get('pedidos/{pedido}/detalhes', [PedidoController::class, 'detalhes'])->name('pedidos.detalhes');
    Route::post('pedidos/{pedido}/cancelar', [PedidoController::class, 'cancelar'])->name('pedidos.cancelar');
});


    


require __DIR__.'/cart.php';
require __DIR__.'/adm.php';
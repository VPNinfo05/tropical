<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post("adm/estoque", [App\Http\Controllers\Api\EstoqueController::class, "store"]);

use App\Http\Controllers\RomaneioController;

// Rota para o romaneio
Route::get('/api-romaneio', [RomaneioController::class, 'index']);
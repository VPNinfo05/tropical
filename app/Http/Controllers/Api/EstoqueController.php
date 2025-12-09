<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreEstoqueRequest;
use App\Models\EstoqueLog;

class EstoqueController extends Controller
{
    public function store(StoreEstoqueRequest $request)
    {
        try {

            $validated = $request->validated();
            $validated["hostname"] = strtoupper($validated["hostname"]);

            EstoqueLog::create($validated);

            return response()->json([
                'status' => 'Atualizado com Sucesso!'
            ], 200);

        } catch (\Throwable $th) {

            return response()->json([
                'errors' => [
                    'fail' => [__('There was an unexpected error when trying to execute the request. Please wait a few minutes and try again. If it persists, please contact us by Email.')],

                    'details' => [__("Technical Details") . ": ". $th->getMessage()]
                ]
            ], 500);
        }
    }
}

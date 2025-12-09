<?php

namespace App\Services;

use Exception;
use App\Models\Loja;
use App\Models\Endereco;
use App\Services\GoogleApi;
use App\Models\Valorminimorota;

class ValorMinimo
{
    protected string $cep;


    public function __construct($cep)
    {
        try {
            $this->cep = preg_replace('/\D/', '', $cep);
        } catch (\Throwable $th) {
            $this->cep = $cep;
        }
    }

    public function __invoke()
    {
        try {
            $origem       = Loja::where('e_saida_entrega', true)->first()->cep;
            $destino      = $this->cep;
            $googleApi    = new GoogleApi;
            $pesquisarota = $googleApi->get_pesquisarota($origem, $destino);

            if($pesquisarota == null){
                return false;
            }

            $valorMinimo = Valorminimorota::query()
                ->where('km_inicio', '<=', $pesquisarota->distancia_km)
                ->where('km_final', '>=', $pesquisarota->distancia_km)
                ->first()
                ->valor_minimo;

            return $valorMinimo;
        } catch (\Throwable $th) {
            return null;
        }
    }

}

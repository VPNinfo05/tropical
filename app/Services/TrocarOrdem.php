<?php

namespace App\Services;

class TrocarOrdem
{
    protected object $model; 

    protected object $modelComOrdem;

    public function __construct($model,  $modelComOrdem)
    {
        $this->model = $model;
        $this->modelComOrdem = $modelComOrdem;
    }

    public function __invoke()
    {
        if( $this->modelComOrdem == null ) {
            return;
        }

        $oldOrdem = $this->model->ordem; 
        $newOrdem = $this->modelComOrdem->ordem; 

        $this->modelComOrdem->update([
            'ordem' => 99999999
        ]);
        $this->model->update([
            'ordem' => $newOrdem
        ]); 
        $this->modelComOrdem->update([
            'ordem' => $oldOrdem
        ]);
    }

}
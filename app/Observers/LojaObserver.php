<?php

namespace App\Observers;

use App\Models\Loja;
use App\Models\Horario;

class LojaObserver
{
    /**
     * Handle the Loja "created" event.
     *
     * @param  \App\Models\Loja  $loja
     * @return void
     */
    public function created(Loja $loja)
    {
        for ($i = 0; $i <= 6; $i++) {
            Horario::create([
                'loja_id'       => $loja->id,
                'dia_da_semana' => $i,
                'status'        => $i == 0 ? 0 : 1,
                'hora_inicio'   => '08:00',
                'hora_final'    => '18:00',
            ]);
        }
    }

    /**
     * Handle the Loja "updated" event.
     *
     * @param  \App\Models\Loja  $loja
     * @return void
     */
    public function updated(Loja $loja)
    {
        //
    }

    /**
     * Handle the Loja "deleted" event.
     *
     * @param  \App\Models\Loja  $loja
     * @return void
     */
    public function deleted(Loja $loja)
    {
        //
    }

    /**
     * Handle the Loja "restored" event.
     *
     * @param  \App\Models\Loja  $loja
     * @return void
     */
    public function restored(Loja $loja)
    {
        //
    }

    /**
     * Handle the Loja "force deleted" event.
     *
     * @param  \App\Models\Loja  $loja
     * @return void
     */
    public function forceDeleted(Loja $loja)
    {
        //
    }
}

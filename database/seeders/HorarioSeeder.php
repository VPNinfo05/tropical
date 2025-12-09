<?php

namespace Database\Seeders;

use App\Models\Loja;
use App\Models\Horario;
use Illuminate\Database\Seeder;

class HorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach( Loja::doesntHave('horarios')->get() as $loja ){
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
    }
}

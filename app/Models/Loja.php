<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Loja extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $guarded = [];
    protected static $logUnguarded = true;
    
    public function funcionarios()
    {
        return $this->hasMany(Funcionario::class);
    }
    
    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }
}

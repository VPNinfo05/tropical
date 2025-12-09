<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Categoria extends BaseModel
{
    use HasFactory;
    use LogsActivity;
    
    protected $guarded = [];
    protected static $logUnguarded = true;
    
    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }

    public function setOrdemAttribute($value)
    {
        $categoriaComOrdem = Self::query()
            ->where('ordem', $value)
            ->where('id', '<>', $this->id)
            ->first();

        if( $categoriaComOrdem ){
            $this->ordem
                ? $categoriaComOrdem->setRawAttributes(['ordem' => $this->ordem])->save()
                : Self::where('ordem', '>=', $value)->increment('ordem');
        }

        $this->attributes['ordem'] = $value;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Produto extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $guarded = [];
    protected static $logUnguarded = true;

    public function disponivel()
    {
        return $this->status == 1;
    }
    public function getImagemPath(){
        if(optional($this->imagem)->path){
            return asset("storage/{$this->imagem->path}");
        }else{
            return url('/images/produto_default.jpg');
        }
    }

    public function items()
    {
        return $this->hasMany(Item::class);
    }
    public function imagem()
    {
        return $this->hasOne(Imagem::class);
    }
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    public function pedidoitems()
    {
        return $this->hasMany(Pedidoitem::class);
    }


}

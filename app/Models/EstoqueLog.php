<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstoqueLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'hostname',
        'datahora'
    ];

    protected $casts = [
        'datahora' => 'datetime',
    ];

    /**
     * Get the estoqueEsteira that owns the EstoqueLog
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function estoqueEsteira(): BelongsTo
    {
        return $this->belongsTo(EstoqueEsteira::class, "hostname", "hostname");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstoquePeriodo extends Model
{
    use HasFactory;

    protected $fillable = [
        'estoque_esteira_id',
        'produto_id',
        'item_id',
        'hostname',
        'nome',
        'local',
        'inicio',
        'fim'
    ];

    /**
     * Get the estoqueEsteira that owns the EstoquePeriodo
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function estoqueEsteira(): BelongsTo
    {
        return $this->belongsTo(EstoqueEsteira::class);
    }

    /**
     * Get the item that owns the EstoquePeriodo
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Get the produto that owns the EstoquePeriodo
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class);
    }

    /**
     * Get all of the esteiraLogs for the EstoquePeriodo
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function estoqueLogs(): HasMany
    {
        return $this->hasMany(EstoqueLog::class, 'hostname', 'hostname');
    }

    public function logs($perPage = 0)
    {
        $query = ($this->fim == null)
                    ? $this->estoqueLogs()->where("datahora",">=", $this->inicio)
                    : $this->estoqueLogs()->whereBetween("datahora", [$this->inicio, $this->fim])
                ;

        return ( $perPage < 1 ) ? $query->get() : $query->paginate($perPage);

    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntradaSaldo extends Model
{
    protected $table = 'entradas_saldo';

    protected $fillable = [
        'operadora_id',
        'monto',
        'referencia',
        'notas',
    ];

    public function operadora(): BelongsTo
    {
        return $this->belongsTo(Operadora::class);
    }
}

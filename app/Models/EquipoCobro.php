<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoCobro extends Model
{
    use HasFactory;

    protected $table = 'equipos_cobro';

    protected $fillable = [
        'encuesta_empresa_id',
        'marca',
        'modelo',
        'numero_serie',
        'id_interno',
    ];

    public function encuestaEmpresa(): BelongsTo
    {
        return $this->belongsTo(EncuestaEmpresa::class, 'encuesta_empresa_id');
    }
}

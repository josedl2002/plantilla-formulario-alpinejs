<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpresaEstado extends Model
{
    use HasFactory;

    protected $table = 'empresa_estados';

    protected $fillable = [
        'encuesta_empresa_id',
        'unidades_transporte',
        'lineas_afiliadas',
        'pasajeros_activos',
        'pasajeros_diarios',
        'estado_presencia',
        'metodo_qr',
        'metodo_bluetooth',
        'metodo_nfc',
    ];

    protected function casts(): array
    {
        return [
            'unidades_transporte' => 'integer',
            'lineas_afiliadas' => 'integer',
            'pasajeros_activos' => 'integer',
            'metodo_qr' => 'boolean',
            'metodo_bluetooth' => 'boolean',
            'metodo_nfc' => 'boolean',
        ];
    }

    public function encuestaEmpresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(EncuestaEmpresa::class, 'encuesta_empresa_id');
    }
}

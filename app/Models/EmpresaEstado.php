<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmpresaEstado extends Model
{
    use HasFactory;

    protected $table = 'empresa_estados';

    protected $fillable = [
        'encuesta_empresa_id',
        'estado_presencia',
        'unidades_transporte',
        'lineas_afiliadas',
        'pasajeros_diarios',
        'metodo_qr',
        'metodo_bluetooth',
        'metodo_nfc',
    ];

    protected function casts(): array
    {
        return [
            'unidades_transporte' => 'integer',
            'lineas_afiliadas' => 'integer',
            'pasajeros_diarios' => 'integer',
            'metodo_qr' => 'boolean',
            'metodo_bluetooth' => 'boolean',
            'metodo_nfc' => 'boolean',
        ];
    }

    public function encuestaEmpresa(): BelongsTo
    {
        return $this->belongsTo(EncuestaEmpresa::class, 'encuesta_empresa_id');
    }

    public function rutas(): HasMany
    {
        return $this->hasMany(Ruta::class, 'empresa_estado_id');
    }
}

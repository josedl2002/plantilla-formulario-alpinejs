<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EncuestaEmpresa extends Model
{
    use HasFactory;

    protected $table = 'encuesta_empresas';

    protected $fillable = [
        'empresa',
        'contacto',
        'telefono',
        'descripcion_basica',
        'maneja_offline',
        'observacion',
        'asistencia_reunion',
        'cantidad_personas',
    ];

    protected function casts(): array
    {
        return [
            'cantidad_personas' => 'integer',
            'maneja_offline' => 'boolean',
        ];
    }

    public function empresaEstados(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(EmpresaEstado::class, 'encuesta_empresa_id');
    }
}

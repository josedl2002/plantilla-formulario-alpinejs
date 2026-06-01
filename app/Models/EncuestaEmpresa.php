<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EncuestaEmpresa extends Model
{
    use HasFactory;

    protected $table = 'encuesta_empresas';

    protected $fillable = [
        'nombre_empresa',
        'rif',
        'nombre_comercial',
        'contacto',
        'telefono',
        'correo_electronico',
        'observacion',
        'propuesta_comunicacion',
        'estrategias_comunicacion',
        'estrategias_comerciales',
        'seguridad_operacional',
    ];

    public function empresaEstados(): HasMany
    {
        return $this->hasMany(EmpresaEstado::class, 'encuesta_empresa_id');
    }

    public function equiposCobro(): HasMany
    {
        return $this->hasMany(EquipoCobro::class, 'encuesta_empresa_id');
    }
}

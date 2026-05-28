<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ruta extends Model
{
    use HasFactory;

    protected $table = 'rutas';

    protected $fillable = [
        'empresa_estado_id',
        'nombre_codigo',
        'origen',
        'destino',
    ];

    public function empresaEstado(): BelongsTo
    {
        return $this->belongsTo(EmpresaEstado::class, 'empresa_estado_id');
    }
}

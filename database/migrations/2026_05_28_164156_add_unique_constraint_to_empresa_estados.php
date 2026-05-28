<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->unique(['encuesta_empresa_id', 'estado_presencia'], 'uq_encuesta_empresa_estado');
        });
    }

    public function down(): void
    {
        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->dropUnique('uq_encuesta_empresa_estado');
        });
    }
};

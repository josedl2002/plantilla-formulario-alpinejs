<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('encuesta_empresas', function (Blueprint $table) {
            $table->dropColumn(['empresa', 'descripcion_basica', 'maneja_offline', 'asistencia_reunion', 'cantidad_personas']);
        });

        Schema::table('encuesta_empresas', function (Blueprint $table) {
            $table->string('nombre_empresa')->nullable()->after('id');
            $table->string('rif')->nullable()->after('nombre_empresa');
            $table->string('nombre_comercial')->nullable()->after('rif');
            $table->string('correo_electronico')->nullable()->after('telefono');
            $table->text('propuesta_comunicacion')->nullable()->after('observacion');
        });
    }

    public function down(): void
    {
        Schema::table('encuesta_empresas', function (Blueprint $table) {
            $table->dropColumn(['nombre_empresa', 'rif', 'nombre_comercial', 'correo_electronico', 'propuesta_comunicacion']);
        });

        Schema::table('encuesta_empresas', function (Blueprint $table) {
            $table->string('empresa')->after('id');
            $table->text('descripcion_basica')->nullable()->after('telefono');
            $table->boolean('maneja_offline')->default(false)->after('descripcion_basica');
            $table->boolean('asistencia_reunion')->nullable()->after('observacion');
            $table->integer('cantidad_personas')->nullable()->after('asistencia_reunion');
        });
    }
};

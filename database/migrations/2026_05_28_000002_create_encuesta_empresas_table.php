<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encuesta_empresas', function (Blueprint $table) {
            $table->id();
            $table->string('empresa');
            $table->string('contacto')->nullable();
            $table->string('telefono')->nullable();
            $table->text('descripcion_basica')->nullable();
            $table->boolean('maneja_offline')->default(false);
            $table->text('observacion')->nullable();
            $table->boolean('asistencia_reunion')->nullable();
            $table->integer('cantidad_personas')->nullable();

            $table->timestamps();
            $table->index('empresa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('encuesta_empresas');
    }
};

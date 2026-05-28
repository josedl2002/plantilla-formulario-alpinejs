<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos_cobro', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_empresa_id')->constrained()->cascadeOnDelete();
            $table->string('marca');
            $table->string('modelo');
            $table->string('numero_serie');
            $table->string('id_interno')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos_cobro');
    }
};

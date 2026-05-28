<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empresa_estados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_empresa_id')->constrained()->cascadeOnDelete();
            $table->string('estado_presencia')->nullable();
            $table->integer('unidades_transporte')->nullable();
            $table->integer('lineas_afiliadas')->nullable();
            $table->integer('pasajeros_activos')->nullable();
            $table->string('pasajeros_diarios')->nullable();
            $table->boolean('metodo_qr')->default(false);
            $table->boolean('metodo_bluetooth')->default(false);
            $table->boolean('metodo_nfc')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresa_estados');
    }
};

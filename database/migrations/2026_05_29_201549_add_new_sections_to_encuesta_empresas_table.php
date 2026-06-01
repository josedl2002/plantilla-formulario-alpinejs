<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('encuesta_empresas', function (Blueprint $table) {
            $table->text('estrategias_comunicacion')->nullable()->after('propuesta_comunicacion');
            $table->text('estrategias_comerciales')->nullable()->after('estrategias_comunicacion');
            $table->text('seguridad_operacional')->nullable()->after('estrategias_comerciales');
        });
    }

    public function down(): void
    {
        Schema::table('encuesta_empresas', function (Blueprint $table) {
            $table->dropColumn(['estrategias_comunicacion', 'estrategias_comerciales', 'seguridad_operacional']);
        });
    }
};

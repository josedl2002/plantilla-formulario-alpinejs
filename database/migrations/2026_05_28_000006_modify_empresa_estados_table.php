<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->dropColumn(['pasajeros_activos']);
        });

        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->renameColumn('pasajeros_diarios', 'pasajeros_diarios_old');
        });

        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->integer('pasajeros_diarios')->nullable()->after('lineas_afiliadas');
        });

        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->dropColumn('pasajeros_diarios_old');
        });
    }

    public function down(): void
    {
        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->dropColumn('pasajeros_diarios');
        });

        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->string('pasajeros_diarios')->nullable()->after('lineas_afiliadas');
        });

        Schema::table('empresa_estados', function (Blueprint $table) {
            $table->integer('pasajeros_activos')->nullable()->after('lineas_afiliadas');
        });
    }
};

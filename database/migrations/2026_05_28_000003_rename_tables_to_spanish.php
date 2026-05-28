<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('passenger_company_forms', 'empresas_pasajes');
        Schema::rename('company_state_entries', 'entradas_estados');
    }

    public function down(): void
    {
        Schema::rename('entradas_estados', 'company_state_entries');
        Schema::rename('empresas_pasajes', 'passenger_company_forms');
    }
};

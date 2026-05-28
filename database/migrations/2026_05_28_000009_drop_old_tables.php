<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('empresas');
        Schema::dropIfExists('estados');
    }

    public function down(): void
    {
        // The reference tables can't be recreated with data,
        // but at least they existed before.
        // No-op for safety.
    }
};

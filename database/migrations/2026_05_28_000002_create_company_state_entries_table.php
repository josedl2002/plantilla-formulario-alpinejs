<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_state_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('passenger_company_form_id')->constrained()->cascadeOnDelete();

            $table->string('state');
            $table->unsignedInteger('transport_units')->nullable();
            $table->string('affiliated_lines')->nullable();
            $table->unsignedInteger('registered_passengers')->nullable();
            $table->string('daily_passengers')->nullable();
            $table->boolean('payment_qr')->default(false);
            $table->boolean('payment_bluetooth')->default(false);
            $table->boolean('payment_nfc')->default(false);
            $table->boolean('supports_offline')->default(false);
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_state_entries');
    }
};

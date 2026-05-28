<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passenger_company_forms', function (Blueprint $table): void {
            $table->id();

            $table->string('company_name');
            $table->string('contact_name')->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->text('observations')->nullable();
            $table->boolean('meeting_attendance')->default(false);
            $table->unsignedInteger('attendee_count')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passenger_company_forms');
    }
};

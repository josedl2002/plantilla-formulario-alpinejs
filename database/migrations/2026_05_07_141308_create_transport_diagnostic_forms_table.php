<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_diagnostic_forms', function (Blueprint $table): void {
            $table->id();

            // 1. General de la Entidad
            $table->string('entity_name');
            $table->enum('transport_type', ['Terrestre', 'Aéreo', 'Acuático', 'Multimodal']);
            $table->string('country_region');
            $table->string('authority_name');
            $table->string('authority_position')->nullable();
            $table->string('authority_email')->nullable();
            $table->string('authority_phone', 50)->nullable();
            $table->text('geo_distribution')->nullable();
            $table->boolean('has_situational_room_general')->default(false);
            $table->text('situational_room_locations')->nullable();
            $table->string('room_responsible_name')->nullable();
            $table->string('room_responsible_phone', 50)->nullable();
            $table->string('room_responsible_email')->nullable();
            $table->string('entity_logo_path')->nullable();
            $table->string('entity_email')->nullable();
            $table->string('entity_phone', 50)->nullable();

            // 2. Existencia de Sala Situacional
            $table->boolean('has_situational_room')->default(false);
            $table->string('room_name')->nullable();
            $table->year('room_year')->nullable();
            $table->boolean('room_operates_24_7')->default(false);
            $table->text('room_sectors')->nullable();

            // 3. Gestión y Seguimiento
            $table->boolean('continuous_monitoring')->default(false);
            $table->enum('update_frequency', [
                'Tiempo real',
                'Cada hora',
                'Diaria',
                'Semanal',
                'Mensual',
                'Otra'
            ])->nullable();
            $table->text('monitored_data_types')->nullable();

            // 4. Indicadores
            $table->boolean('has_indicators')->default(false);
            $table->text('indicator_types')->nullable();
            $table->text('indicator_examples')->nullable();
            $table->enum('indicators_standardized', ['Sí', 'No', 'Parcial'])->nullable();
            $table->text('indicators')->nullable();
            $table->boolean('dashboard_visualization')->default(false);

            // 5. Tecnología
            $table->text('systems_used')->nullable();
            $table->enum('integration_level', ['Nulo', 'Bajo', 'Medio', 'Alto', 'Total'])->nullable();
            $table->text('technologies_used')->nullable();
            $table->boolean('data_centralized')->default(false);
            $table->enum('tech_data_real_time', ['Sí', 'No', 'Parcial'])->nullable();
            $table->text('langs_frameworks')->nullable();
            $table->boolean('has_public_api')->default(false);
            $table->string('api_documentation_url', 500)->nullable();
            $table->boolean('metadata_automation')->default(false);
            $table->boolean('has_etl')->default(false);
            $table->string('etl_tools', 255)->nullable();
            $table->enum('electricity_status', ['Mala', 'Regular', 'Buena'])->nullable();
            $table->enum('internet_status', ['Mala', 'Regular', 'Buena'])->nullable();
            $table->boolean('has_generator')->default(false);
            $table->string('bandwidth', 100)->nullable();

            // 6. Interoperabilidad
            $table->boolean('shares_data')->default(false);
            $table->boolean('interop_standards')->default(false);
            $table->text('interop_standards_list')->nullable();
            $table->text('interop_limitations')->nullable();
            $table->enum('interop_knowledge_level', ['Nulo', 'Básico', 'Intermedio', 'Avanzado'])->nullable();

            // 7. Talento Humano
            $table->integer('backend_count')->unsigned()->default(0);
            $table->enum('backend_level', ['Nulo', 'Básico', 'Intermedio', 'Avanzado'])->nullable();
            $table->integer('frontend_count')->unsigned()->default(0);
            $table->enum('frontend_level', ['Nulo', 'Básico', 'Intermedio', 'Avanzado'])->nullable();
            $table->integer('database_count')->unsigned()->default(0);
            $table->enum('database_level', ['Nulo', 'Básico', 'Intermedio', 'Avanzado'])->nullable();
            $table->integer('fullstack_count')->unsigned()->default(0);
            $table->enum('fullstack_level', ['Nulo', 'Básico', 'Intermedio', 'Avanzado'])->nullable();
            $table->integer('cybersecurity_count')->unsigned()->default(0);
            $table->enum('cybersecurity_level', ['Nulo', 'Básico', 'Intermedio', 'Avanzado'])->nullable();
            $table->enum('training_availability', ['Inmediata', '3-6 meses', '6-12 meses', 'No disponible'])->nullable();

            // 8. Gobernanza y Seguridad
            $table->boolean('data_policies')->default(false);
            $table->text('governance_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['transport_type', 'country_region', 'has_situational_room', 'data_centralized']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_diagnostic_forms');
    }
};
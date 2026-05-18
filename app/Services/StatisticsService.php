<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Entity;
use App\Models\TransportDiagnosticForm;
use App\Services\Contracts\StatisticsServiceInterface;

class StatisticsService implements StatisticsServiceInterface
{
    public function aggregate(): array
    {
        $model = TransportDiagnosticForm::class;

        return [
            'total' => $model::count(),

            'transportTypes' => $model::selectRaw('transport_type, COUNT(*) as count')
                ->groupBy('transport_type')->pluck('count', 'transport_type'),

            'situationalRoom' => [
                'Sí' => $model::where('has_situational_room', true)->count(),
                'No' => $model::where('has_situational_room', false)->count(),
            ],

            'hasSituationalRoomGeneral' => [
                'Sí' => $model::where('has_situational_room_general', true)->count(),
                'No' => $model::where('has_situational_room_general', false)->count(),
            ],

            'roomOperates24_7' => [
                'Sí' => $model::where('has_situational_room', true)->where('room_operates_24_7', true)->count(),
                'No' => $model::where('has_situational_room', true)->where('room_operates_24_7', false)->count(),
            ],

            'integrationLevels' => $model::selectRaw('integration_level, COUNT(*) as count')
                ->groupBy('integration_level')->pluck('count', 'integration_level'),

            'updateFrequencies' => $model::selectRaw('update_frequency, COUNT(*) as count')
                ->groupBy('update_frequency')->pluck('count', 'update_frequency'),

            'continuousMonitoring' => [
                'Sí' => $model::where('continuous_monitoring', true)->count(),
                'No' => $model::where('continuous_monitoring', false)->count(),
            ],

            'dataCentralized' => [
                'Sí' => $model::where('data_centralized', true)->count(),
                'No' => $model::where('data_centralized', false)->count(),
            ],

            'techDataRealTime' => $model::selectRaw('tech_data_real_time, COUNT(*) as count')
                ->whereNotNull('tech_data_real_time')->groupBy('tech_data_real_time')
                ->pluck('count', 'tech_data_real_time'),

            'hasIndicators' => [
                'Sí' => $model::where('has_indicators', true)->count(),
                'No' => $model::where('has_indicators', false)->count(),
            ],

            'indicatorsStandardized' => $model::selectRaw('indicators_standardized, COUNT(*) as count')
                ->whereNotNull('indicators_standardized')->groupBy('indicators_standardized')
                ->pluck('count', 'indicators_standardized'),

            'hasPublicApi' => [
                'Sí' => $model::where('has_public_api', true)->count(),
                'No' => $model::where('has_public_api', false)->count(),
            ],

            'hasEtl' => [
                'Sí' => $model::where('has_etl', true)->count(),
                'No' => $model::where('has_etl', false)->count(),
            ],

            'sharesData' => [
                'Sí' => $model::where('shares_data', true)->count(),
                'No' => $model::where('shares_data', false)->count(),
            ],

            'interopStandards' => [
                'Sí' => $model::where('interop_standards', true)->count(),
                'No' => $model::where('interop_standards', false)->count(),
            ],

            'talentCounts' => $model::selectRaw(
                'COALESCE(SUM(backend_count),0) as backend, COALESCE(SUM(frontend_count),0) as frontend, COALESCE(SUM(database_count),0) as database, COALESCE(SUM(fullstack_count),0) as fullstack, COALESCE(SUM(cybersecurity_count),0) as cybersecurity'
            )->first()->toArray(),

            'talentLevels' => [
                'Backend' => $model::selectRaw('backend_level, COUNT(*) as count')
                    ->whereNotNull('backend_level')->groupBy('backend_level')
                    ->pluck('count', 'backend_level'),
                'Frontend' => $model::selectRaw('frontend_level, COUNT(*) as count')
                    ->whereNotNull('frontend_level')->groupBy('frontend_level')
                    ->pluck('count', 'frontend_level'),
                'Base de Datos' => $model::selectRaw('database_level, COUNT(*) as count')
                    ->whereNotNull('database_level')->groupBy('database_level')
                    ->pluck('count', 'database_level'),
                'Full Stack' => $model::selectRaw('fullstack_level, COUNT(*) as count')
                    ->whereNotNull('fullstack_level')->groupBy('fullstack_level')
                    ->pluck('count', 'fullstack_level'),
                'Ciberseguridad' => $model::selectRaw('cybersecurity_level, COUNT(*) as count')
                    ->whereNotNull('cybersecurity_level')->groupBy('cybersecurity_level')
                    ->pluck('count', 'cybersecurity_level'),
            ],

            'trainingAvailability' => $model::selectRaw('training_availability, COUNT(*) as count')
                ->whereNotNull('training_availability')->groupBy('training_availability')
                ->pluck('count', 'training_availability'),

            'dataPolicies' => [
                'Sí' => $model::where('data_policies', true)->count(),
                'No' => $model::where('data_policies', false)->count(),
            ],

            'pendingEntities' => Entity::where('active', true)
                ->whereNotIn('name', $model::pluck('entity_name'))
                ->count(),
        ];
    }

    public function pendingEntities(): int
    {
        return Entity::where('active', true)
            ->whereNotIn('name', TransportDiagnosticForm::pluck('entity_name'))
            ->count();
    }

    public function dashboard(): array
    {
        return array_merge($this->aggregate(), [
            'recent' => TransportDiagnosticForm::latest()->take(10)->get(),
        ]);
    }
}

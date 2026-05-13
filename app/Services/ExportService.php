<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\TransportDiagnosticForm;
use App\Services\Contracts\ExportServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService implements ExportServiceInterface
{
    public function toCsv(): StreamedResponse
    {
        $forms = TransportDiagnosticForm::all();

        $headers = [
            'Content-Type' => 'text/xlsx; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="diagnosticos_' . now()->format('Y-m-d') . '.xlsx"',
        ];

        $callback = function () use ($forms) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'ID', 'Entidad', 'Tipo Transporte', 'País/Región',
                'Máxima Autoridad', 'Cargo', 'Correo Autoridad', 'Teléfono Autoridad',
                'Distribución Geográfica', 'Sala Situacional General', 'Ubicaciones Sala',
                'Responsable Sala', 'Teléfono Responsable', 'Correo Responsable',
                'Logo', 'Correo Institucional', 'Teléfono Institucional',
                'Sala Situacional Activa', 'Nombre Sala', 'Año Sala', 'Opera 24/7',
                'Monitoreo Continuo', 'Frecuencia Actualización', 'Datos Monitoreados',
                'Tiene Indicadores', 'Tipos Indicadores', 'Ejemplos Indicadores',
                'Indicadores Estandarizados', 'Detalle Indicadores', 'Dashboard Visualización',
                'Sistemas Usados', 'Nivel Integración', 'Tecnologías',
                'Datos Centralizados', 'Tiempo Real', 'Lenguajes/Frameworks',
                'API Pública', 'URL Documentación API',
                'Metadatos Automatización', 'Tiene ETL', 'Herramientas ETL',
                'Comparte Datos', 'Estándares Interop', 'Lista Estándares', 'Limitaciones Interop',
                'Backend Cant', 'Backend Nivel',
                'Frontend Cant', 'Frontend Nivel',
                'BD Cant', 'BD Nivel',
                'FullStack Cant', 'FullStack Nivel',
                'Ciberseguridad Cant', 'Ciberseguridad Nivel',
                'Disponibilidad Formación',
                'Políticas Datos', 'Notas Gobernanza',
                'Creado', 'Actualizado',
            ]);

            foreach ($forms as $form) {
                fputcsv($output, [
                    $form->id, $form->entity_name, $form->transport_type, $form->country_region,
                    $form->authority_name, $form->authority_position, $form->authority_email, $form->authority_phone,
                    $form->geo_distribution, $form->has_situational_room_general ? 'Sí' : 'No', $form->situational_room_locations,
                    $form->room_responsible_name, $form->room_responsible_phone, $form->room_responsible_email,
                    $form->entity_logo_path, $form->entity_email, $form->entity_phone,
                    $form->has_situational_room ? 'Sí' : 'No', $form->room_name, $form->room_year, $form->room_operates_24_7 ? 'Sí' : 'No',
                    $form->continuous_monitoring ? 'Sí' : 'No', $form->update_frequency, $form->monitored_data_types,
                    $form->has_indicators ? 'Sí' : 'No', $form->indicator_types, $form->indicator_examples,
                    $form->indicators_standardized, $form->indicators, $form->dashboard_visualization ? 'Sí' : 'No',
                    $form->systems_used, $form->integration_level, $form->technologies_used,
                    $form->data_centralized ? 'Sí' : 'No', $form->tech_data_real_time, $form->langs_frameworks,
                    $form->has_public_api ? 'Sí' : 'No', $form->api_documentation_url,
                    $form->metadata_automation ? 'Sí' : 'No', $form->has_etl ? 'Sí' : 'No', $form->etl_tools,
                    $form->shares_data ? 'Sí' : 'No', $form->interop_standards ? 'Sí' : 'No', $form->interop_standards_list,
                    $form->interop_limitations,
                    $form->backend_count, $form->backend_level,
                    $form->frontend_count, $form->frontend_level,
                    $form->database_count, $form->database_level,
                    $form->fullstack_count, $form->fullstack_level,
                    $form->cybersecurity_count, $form->cybersecurity_level,
                    $form->training_availability,
                    $form->data_policies ? 'Sí' : 'No', $form->governance_notes,
                    $form->created_at, $form->updated_at,
                ]);
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }
}

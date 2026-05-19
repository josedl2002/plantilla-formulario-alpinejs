<?php
declare(strict_types=1);
namespace App\Services;
use App\Models\TransportDiagnosticForm;
use App\Services\Contracts\ExportServiceInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
class ExportService implements ExportServiceInterface
{
    public function toExcel(): StreamedResponse
    {
        $forms = TransportDiagnosticForm::all();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        // Encabezados
        $headers = [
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
        ];
        // Escribir encabezados en fila 1
        foreach ($headers as $colIndex => $header) {
    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
    $sheet->setCellValue($colLetter . '1', $header);
}
        // Escribir datos
        $row = 2;
        foreach ($forms as $form) {
    $sheet->setCellValue('A' . $row, $form->id);
    $sheet->setCellValue('B' . $row, $form->entity_name);
    $sheet->setCellValue('C' . $row, $form->transport_type);
    $sheet->setCellValue('D' . $row, $form->country_region);
            $sheet->setCellValue('E' . $row, $form->authority_name);
            $sheet->setCellValue('F' . $row, $form->authority_position);
            $sheet->setCellValue('G' . $row, $form->authority_email);
            $sheet->setCellValue('H' . $row, $form->authority_phone);
            $sheet->setCellValue('I' . $row, $form->geo_distribution);
            $sheet->setCellValue('J' . $row, $form->has_situational_room_general ? 'Sí' : 'No');
            $sheet->setCellValue('K' . $row, $form->situational_room_locations);
            $sheet->setCellValue('L' . $row, $form->room_responsible_name);
            $sheet->setCellValue('M' . $row, $form->room_responsible_phone);
            $sheet->setCellValue('N' . $row, $form->room_responsible_email);
            $sheet->setCellValue('O' . $row, $form->entity_logo_path);
            $sheet->setCellValue('P' . $row, $form->entity_email);
            $sheet->setCellValue('Q' . $row, $form->entity_phone);
            $sheet->setCellValue('R' . $row, $form->has_situational_room ? 'Sí' : 'No');
            $sheet->setCellValue('S' . $row, $form->room_name);
            $sheet->setCellValue('T' . $row, $form->room_year);
            $sheet->setCellValue('U' . $row, $form->room_operates_24_7 ? 'Sí' : 'No');
            $sheet->setCellValue('V' . $row, $form->continuous_monitoring ? 'Sí' : 'No');
            $sheet->setCellValue('W' . $row, $form->update_frequency);
            $sheet->setCellValue('X' . $row, $form->monitored_data_types);
            $sheet->setCellValue('Y' . $row, $form->has_indicators ? 'Sí' : 'No');
            $sheet->setCellValue('Z' . $row, $form->indicator_types);
            $sheet->setCellValue('AA' . $row, $form->indicator_examples);
            $sheet->setCellValue('AB' . $row, $form->indicators_standardized);
            $sheet->setCellValue('AC' . $row, $form->indicators);
            $sheet->setCellValue('AD' . $row, $form->dashboard_visualization ? 'Sí' : 'No');
            $sheet->setCellValue('AE' . $row, $form->systems_used);
            $sheet->setCellValue('AF' . $row, $form->integration_level);
            $sheet->setCellValue('AG' . $row, $form->technologies_used);
            $sheet->setCellValue('AH' . $row, $form->data_centralized ? 'Sí' : 'No');
            $sheet->setCellValue('AI' . $row, $form->tech_data_real_time);
            $sheet->setCellValue('AJ' . $row, $form->langs_frameworks);
            $sheet->setCellValue('AK' . $row, $form->has_public_api ? 'Sí' : 'No');
            $sheet->setCellValue('AL' . $row, $form->api_documentation_url);
            $sheet->setCellValue('AM' . $row, $form->metadata_automation ? 'Sí' : 'No');
            $sheet->setCellValue('AN' . $row, $form->has_etl ? 'Sí' : 'No');
            $sheet->setCellValue('AO' . $row, $form->etl_tools);
            $sheet->setCellValue('AP' . $row, $form->shares_data ? 'Sí' : 'No');
            $sheet->setCellValue('AQ' . $row, $form->interop_standards ? 'Sí' : 'No');
            $sheet->setCellValue('AR' . $row, $form->interop_standards_list);
            $sheet->setCellValue('AS' . $row, $form->interop_limitations);
            $sheet->setCellValue('AT' . $row, $form->backend_count);
            $sheet->setCellValue('AU' . $row, $form->backend_level);
            $sheet->setCellValue('AV' . $row, $form->frontend_count);
            $sheet->setCellValue('AW' . $row, $form->frontend_level);
            $sheet->setCellValue('AX' . $row, $form->database_count);
            $sheet->setCellValue('AY' . $row, $form->database_level);
            $sheet->setCellValue('AZ' . $row, $form->fullstack_count);
            $sheet->setCellValue('BA' . $row, $form->fullstack_level);
            $sheet->setCellValue('BB' . $row, $form->cybersecurity_count);
            $sheet->setCellValue('BC' . $row, $form->cybersecurity_level);
            $sheet->setCellValue('BD' . $row, $form->training_availability);
            $sheet->setCellValue('BE' . $row, $form->data_policies ? 'Sí' : 'No');
            $sheet->setCellValue('BF' . $row, $form->governance_notes);
            $sheet->setCellValue('BG' . $row, (string) $form->created_at);
            $sheet->setCellValue('BH' . $row, (string) $form->updated_at);
            $row++;
        }
        $writer = new Xlsx($spreadsheet);
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            200,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="diagnosticos_' . now()->format('Y-m-d') . '.xlsx"',
            ]
        );
    }
}
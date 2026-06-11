<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EncuestaEmpresa;
use App\Services\Contracts\ExportServiceInterface;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService implements ExportServiceInterface
{
    public function toExcel(): StreamedResponse
    {
        $response = new StreamedResponse(function () {
            set_time_limit(0);

            if (ob_get_level()) ob_end_clean();
            ob_implicit_flush(true);

            $forms = EncuestaEmpresa::with(['empresaEstados.rutas', 'equiposCobro'])->lazy();

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $headers = [
                'Nombre Empresa', 'RIF', 'Nombre Comercial',
                'Contacto', 'Teléfono', 'Correo Electrónico',
                'Estado', 'Líneas Afiliadas', 'Unidades Transporte',
                'Pasajeros Diarios',
                'Pago QR', 'Pago Bluetooth', 'Pago NFC',
                'Rutas', 'Equipos de Cobro',
                'Propuesta de Comunicación',
                'Estrategias de Comunicación',
                'Estrategias Comerciales',
                'Seguridad Operacional',
                'Observaciones',
                'Fecha Registro',
            ];

            $col = 1;
            foreach ($headers as $header) {
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($col) . '1', $header);
                $col++;
            }

            $sheet->getStyle('A1:U1')->getFont()->setBold(true);

            $row = 2;

            foreach ($forms as $form) {
                $entries = $form->empresaEstados;

                if ($entries->isEmpty()) {
                    $equiposStr = $form->equiposCobro->map(fn($e) => "{$e->marca} {$e->modelo} (Serie:{$e->numero_serie}, Código interno:{$e->id_interno})")->implode('; ');

                    $sheet->setCellValue('A' . $row, $form->nombre_empresa);
                    $sheet->setCellValue('B' . $row, $form->rif);
                    $sheet->setCellValue('C' . $row, $form->nombre_comercial);
                    $sheet->setCellValue('D' . $row, $form->contacto);
                    $sheet->setCellValue('E' . $row, $form->telefono);
                    $sheet->setCellValue('F' . $row, $form->correo_electronico);
                    $sheet->setCellValue('O' . $row, $equiposStr);
                    $sheet->setCellValue('P' . $row, $form->propuesta_comunicacion);
                    $sheet->setCellValue('Q' . $row, $form->estrategias_comunicacion);
                    $sheet->setCellValue('R' . $row, $form->estrategias_comerciales);
                    $sheet->setCellValue('S' . $row, $form->seguridad_operacional);
                    $sheet->setCellValue('T' . $row, $form->observacion);
                    $sheet->setCellValue('U' . $row, $form->created_at?->format('d/m/Y H:i'));

                    $row++;
                } else {
                    foreach ($entries as $entry) {
                        $rutasStr = $entry->rutas->map(fn($r) => "{$r->nombre_codigo}: {$r->origen}->{$r->destino}")->implode('; ');
                        $equiposStr = $form->equiposCobro->map(fn($e) => "{$e->marca} {$e->modelo} (Serie:{$e->numero_serie}, Código interno:{$e->id_interno})")->implode('; ');

                        $sheet->setCellValue('A' . $row, $form->nombre_empresa);
                        $sheet->setCellValue('B' . $row, $form->rif);
                        $sheet->setCellValue('C' . $row, $form->nombre_comercial);
                        $sheet->setCellValue('D' . $row, $form->contacto);
                        $sheet->setCellValue('E' . $row, $form->telefono);
                        $sheet->setCellValue('F' . $row, $form->correo_electronico);
                        $sheet->setCellValue('G' . $row, $entry->estado_presencia);
                        $sheet->setCellValue('H' . $row, $entry->lineas_afiliadas);
                        $sheet->setCellValue('I' . $row, $entry->unidades_transporte);
                        $sheet->setCellValue('J' . $row, $entry->pasajeros_diarios);
                        $sheet->setCellValue('K' . $row, $entry->metodo_qr ? 'Sí' : 'No');
                        $sheet->setCellValue('L' . $row, $entry->metodo_bluetooth ? 'Sí' : 'No');
                        $sheet->setCellValue('M' . $row, $entry->metodo_nfc ? 'Sí' : 'No');
                        $sheet->setCellValue('N' . $row, $rutasStr);
                        $sheet->setCellValue('O' . $row, $equiposStr);
                        $sheet->setCellValue('P' . $row, $form->propuesta_comunicacion);
                        $sheet->setCellValue('Q' . $row, $form->estrategias_comunicacion);
                        $sheet->setCellValue('R' . $row, $form->estrategias_comerciales);
                        $sheet->setCellValue('S' . $row, $form->seguridad_operacional);
                        $sheet->setCellValue('T' . $row, $form->observacion);
                        $sheet->setCellValue('U' . $row, $form->created_at?->format('d/m/Y H:i'));

                        $row++;
                    }
                }
            }

            foreach (range(1, 21) as $col) {
                $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
            }

            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="encuesta_suve_' . now()->format('Y-m-d') . '.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');
        $response->headers->set('X-Accel-Buffering', 'no');

        return $response;
    }
}

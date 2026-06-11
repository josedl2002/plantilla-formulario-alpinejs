<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EncuestaEmpresa;
use App\Services\Contracts\ExportServiceInterface;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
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
            $sheet->setTitle('Encuesta SUVE');

            // 1. ENCABEZADOS
            $headers = [
                'Nombre Empresa', 'RIF', 'Nombre Comercial', 'Contacto', 'Teléfono', 'Correo Electrónico', // A-F
                'Estado', 'Líneas Afiliadas', 'Unidades Transporte', 'Pasajeros Diarios', 'Pago QR', 'Pago Bluetooth', 'Pago NFC', // G-M
                'Ruta (Nombre / Origen -> Destino)', // N
                'Marca', 'Modelo', 'Número de Serie', 'Código Interno', // O-R
                'Estrategias de Comunicación', 'Estrategias Comerciales', 'Seguridad Operacional', 'Observaciones', 'Fecha Registro' // S-W
            ];

            $lastColLetter = Coordinate::stringFromColumnIndex(count($headers));
            $colIndex = 1;
            foreach ($headers as $header) {
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($colIndex) . '1', $header);
                $colIndex++;
            }

            // 2. ESTILOS DE ENCABEZADOS
            $sheet->getStyle("A1:{$lastColLetter}1")->getFont()->setBold(true);

            $sheet->freezePane('A2');
            $sheet->setAutoFilter("A1:{$lastColLetter}1");

            // 3. CONFIGURACIÓN DE COLUMNAS (Anchos y Ajuste de Texto)
            foreach (range(1, count($headers)) as $col) {
                $letter = Coordinate::stringFromColumnIndex($col);
                $sheet->getColumnDimension($letter)->setAutoSize(true);
            }
            
            // Anchos fijos para columnas de texto largo y listas verticales
            $sheet->getColumnDimension('N')->setWidth(35); // Rutas
            $sheet->getColumnDimension('O')->setWidth(20); // Marca
            $sheet->getColumnDimension('P')->setWidth(20); // Modelo
            $sheet->getColumnDimension('Q')->setWidth(20); // Número de Serie
            $sheet->getColumnDimension('R')->setWidth(20); // Código Interno
            
            // Columnas de textos largos
            foreach (['S', 'T', 'U', 'V'] as $col) {
                $sheet->getColumnDimension($col)->setWidth(40);
            }

            // Aplicar "Wrap Text" (Ajuste de texto) y Alineación Superior a las columnas clave
            // Esto es OBLIGATORIO para que los saltos de línea (\n) se vean como listas verticales
            $sheet->getStyle("N2:{$lastColLetter}10000")->getAlignment()
                ->setWrapText(true)
                ->setVertical(Alignment::VERTICAL_TOP);

            // 4. LLENADO DE DATOS (1 Fila por Estado)
            $row = 2;

            foreach ($forms as $form) {
                $estados = $form->empresaEstados;

                // Pre-generar las cadenas de texto con saltos de línea para Equipos
                // (Como los equipos son generales de la empresa, se repetirán en cada fila de estado, pero apilados verticalmente)
                $equiposMarcas = $form->equiposCobro->map(fn($e) => $e->marca)->implode("\n");
                $equiposModelos = $form->equiposCobro->map(fn($e) => $e->modelo)->implode("\n");
                $equiposSeries = $form->equiposCobro->map(fn($e) => $e->numero_serie)->implode("\n");
                $equiposCodigos = $form->equiposCobro->map(fn($e) => $e->id_interno)->implode("\n");

                if ($estados->isEmpty()) {
                    // Si no tiene estados registrados, igual mostramos la empresa
                    $this->writeDataRow($sheet, $row, $form, null, $equiposMarcas, $equiposModelos, $equiposSeries, $equiposCodigos);
                    $row++;
                } else {
                    foreach ($estados as $entry) {
                        // Generar lista vertical de rutas para ESTE estado específico
                        $rutasStr = $entry->rutas->map(fn($r) => "{$r->nombre_codigo}: {$r->origen} -> {$r->destino}")->implode("\n");

                        $this->writeDataRow($sheet, $row, $form, $entry, $rutasStr, $equiposMarcas, $equiposModelos, $equiposSeries, $equiposCodigos);
                        $row++;
                    }
                }
            }

            // 5. GENERAR ARCHIVO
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

    /**
     * Helper para escribir la fila de datos
     */
    private function writeDataRow($sheet, int $row, $form, $entry, $rutasStr, $eqMarcas, $eqModelos, $eqSeries, $eqCodigos): void
    {
        // Datos Empresa (A-F)
        $sheet->setCellValue("A{$row}", $form->nombre_empresa);
        $sheet->setCellValue("B{$row}", $form->rif);
        $sheet->setCellValue("C{$row}", $form->nombre_comercial);
        $sheet->setCellValue("D{$row}", $form->contacto);
        $sheet->setCellValue("E{$row}", $form->telefono);
        $sheet->setCellValue("F{$row}", $form->correo_electronico);

        // Datos Estado (G-M)
        if ($entry) {
            $sheet->setCellValue("G{$row}", $entry->estado_presencia);
            $sheet->setCellValue("H{$row}", $entry->lineas_afiliadas);
            $sheet->setCellValue("I{$row}", $entry->unidades_transporte);
            $sheet->setCellValue("J{$row}", $entry->pasajeros_diarios);
            $sheet->setCellValue("K{$row}", $entry->metodo_qr ? 'Sí' : 'No');
            $sheet->setCellValue("L{$row}", $entry->metodo_bluetooth ? 'Sí' : 'No');
            $sheet->setCellValue("M{$row}", $entry->metodo_nfc ? 'Sí' : 'No');
        }

        // Rutas y Equipos (N-R) - Ya vienen con saltos de línea (\n)
        $sheet->setCellValue("N{$row}", $rutasStr);
        $sheet->setCellValue("O{$row}", $eqMarcas);
        $sheet->setCellValue("P{$row}", $eqModelos);
        $sheet->setCellValue("Q{$row}", $eqSeries);
        $sheet->setCellValue("R{$row}", $eqCodigos);

        // Textos Largos (S-V)
        $sheet->setCellValue("S{$row}", $form->estrategias_comunicacion);
        $sheet->setCellValue("T{$row}", $form->estrategias_comerciales);
        $sheet->setCellValue("U{$row}", $form->seguridad_operacional);
        $sheet->setCellValue("V{$row}", $form->observacion);
        
        // Fecha (W)
        $sheet->setCellValue("W{$row}", $form->created_at?->format('d/m/Y H:i'));

        // Bordes sutiles para las filas
        $sheet->getStyle("A{$row}:W{$row}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => 'CCCCCC']]]
        ]);
    }
}
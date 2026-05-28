<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EncuestaEmpresa;
use App\Services\Contracts\ExportServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService implements ExportServiceInterface
{
    public function toExcel(): StreamedResponse
    {
        $forms = EncuestaEmpresa::with(['empresaEstados.rutas', 'equiposCobro'])->get();

        $headers = [
            'Nombre Empresa', 'RIF', 'Nombre Comercial',
            'Contacto', 'Teléfono', 'Correo Electrónico',
            'Estado', 'Líneas Afiliadas', 'Unidades Transporte',
            'Pasajeros Diarios',
            'Pago QR', 'Pago Bluetooth', 'Pago NFC',
            'Rutas', 'Equipos de Cobro',
            'Propuesta de Comunicación',
            'Observaciones',
            'Fecha Registro',
        ];

        $callback = function () use ($forms, $headers) {
            $output = fopen('php://output', 'w');

            fputcsv($output, $headers, ';');

            foreach ($forms as $form) {
                $entries = $form->empresaEstados;

                if ($entries->isEmpty()) {
                    $equiposStr = $form->equiposCobro->map(fn($e) => "{$e->marca} {$e->modelo} (Serie:{$e->numero_serie})")->implode('; ');

                    fputcsv($output, [
                        $form->nombre_empresa,
                        $form->rif,
                        $form->nombre_comercial,
                        $form->contacto,
                        $form->telefono,
                        $form->correo_electronico,
                        '', '', '', '',
                        '', '', '',
                        '',
                        $equiposStr,
                        $form->propuesta_comunicacion,
                        $form->observacion,
                        $form->created_at?->format('d/m/Y H:i'),
                    ], ';');
                } else {
                    foreach ($entries as $entry) {
                        $rutasStr = $entry->rutas->map(fn($r) => "{$r->nombre_codigo}: {$r->origen}->{$r->destino}")->implode('; ');
                        $equiposStr = $form->equiposCobro->map(fn($e) => "{$e->marca} {$e->modelo} (Serie:{$e->numero_serie})")->implode('; ');

                        fputcsv($output, [
                            $form->nombre_empresa,
                            $form->rif,
                            $form->nombre_comercial,
                            $form->contacto,
                            $form->telefono,
                            $form->correo_electronico,
                            $entry->estado_presencia,
                            $entry->lineas_afiliadas,
                            $entry->unidades_transporte,
                            $entry->pasajeros_diarios,
                            $entry->metodo_qr ? 'Sí' : 'No',
                            $entry->metodo_bluetooth ? 'Sí' : 'No',
                            $entry->metodo_nfc ? 'Sí' : 'No',
                            $rutasStr,
                            $equiposStr,
                            $form->propuesta_comunicacion,
                            $form->observacion,
                            $form->created_at?->format('d/m/Y H:i'),
                        ], ';');
                    }
                }
            }

            fclose($output);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="encuesta_suve_' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EmpresaPasaje;
use App\Services\Contracts\ExportServiceInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportService implements ExportServiceInterface
{
    public function toExcel(): StreamedResponse
    {
        $forms = EmpresaPasaje::with('stateEntries')->get();

        $headers = [
            'Empresa', 'Contacto', 'Teléfono',
            'Estado', 'Unidades Transporte', 'Líneas Afiliadas',
            'Pasajeros Registrados', 'Pasajeros Diarios',
            'Pago QR', 'Pago Bluetooth', 'Pago NFC',
            'Soporta Offline', 'Descripción',
            'Observaciones', 'Asistió Reunión', 'Cant. Personas',
            'Fecha Registro',
        ];

        $callback = function () use ($forms, $headers) {
            $output = fopen('php://output', 'w');

            fputcsv($output, $headers, ';');

            foreach ($forms as $form) {
                $entries = $form->stateEntries;

                if ($entries->isEmpty()) {
                    fputcsv($output, [
                        $form->company_name,
                        $form->contact_name,
                        $form->contact_phone,
                        '', '', '', '', '',
                        '', '', '', '', '',
                        $form->observations,
                        $form->meeting_attendance ? 'Sí' : 'No',
                        $form->attendee_count,
                        $form->created_at?->format('d/m/Y H:i'),
                    ], ';');
                } else {
                    foreach ($entries as $entry) {
                        fputcsv($output, [
                            $form->company_name,
                            $form->contact_name,
                            $form->contact_phone,
                            $entry->state,
                            $entry->transport_units,
                            $entry->affiliated_lines,
                            $entry->registered_passengers,
                            $entry->daily_passengers,
                            $entry->payment_qr ? 'Sí' : 'No',
                            $entry->payment_bluetooth ? 'Sí' : 'No',
                            $entry->payment_nfc ? 'Sí' : 'No',
                            $entry->supports_offline ? 'Sí' : 'No',
                            $entry->description,
                            $form->observations,
                            $form->meeting_attendance ? 'Sí' : 'No',
                            $form->attendee_count,
                            $form->created_at?->format('d/m/Y H:i'),
                        ], ';');
                    }
                }
            }

            fclose($output);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="empresas_pasajes_' . now()->format('Y-m-d') . '.csv"',
        ]);
    }
}

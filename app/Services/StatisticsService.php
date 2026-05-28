<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EmpresaPasaje;
use App\Models\EntradaEstado;
use App\Services\Contracts\StatisticsServiceInterface;

class StatisticsService implements StatisticsServiceInterface
{
    public function aggregate(): array
    {
        $totalCompanies = EmpresaPasaje::count();

        $companiesPerState = EntradaEstado::selectRaw('state, COUNT(*) as count')
            ->groupBy('state')
            ->orderByDesc('count')
            ->pluck('count', 'state');

        $entriesPerCompany = EmpresaPasaje::withCount('stateEntries')
            ->get()
            ->pluck('state_entries_count', 'company_name')
            ->sortDesc();

        $transportUnits = EntradaEstado::selectRaw('COALESCE(SUM(transport_units), 0) as total')
            ->value('total');

        $transportUnitsPerCompany = EmpresaPasaje::withSum('stateEntries', 'transport_units')
            ->get()
            ->pluck('state_entries_sum_transport_units', 'company_name')
            ->map(fn($v) => (int) $v)
            ->filter(fn($v) => $v > 0)
            ->sortDesc();

        $affiliatedLines = EntradaEstado::selectRaw('COALESCE(SUM(CAST(affiliated_lines AS INTEGER)), 0) as total')
            ->whereNotNull('affiliated_lines')
            ->where('affiliated_lines', '!=', 'N/A')
            ->value('total');

        $linesPerCompany = EmpresaPasaje::withSum('stateEntries', 'registered_passengers')
            ->get()
            ->pluck('state_entries_sum_registered_passengers', 'company_name')
            ->map(fn($v) => (int) $v)
            ->filter(fn($v) => $v > 0)
            ->sortDesc();

        $registeredPassengersTotal = EntradaEstado::selectRaw('COALESCE(SUM(registered_passengers), 0) as total')
            ->value('total');

        $registeredPassengersPerCompany = EmpresaPasaje::withSum('stateEntries', 'registered_passengers')
            ->get()
            ->pluck('state_entries_sum_registered_passengers', 'company_name')
            ->map(fn($v) => (int) $v)
            ->filter(fn($v) => $v > 0)
            ->sortDesc();

        $dailyPassengersPerCompany = EntradaEstado::selectRaw('company_name, daily_passengers')
            ->join('empresas_pasajes', 'entradas_estados.passenger_company_form_id', '=', 'empresas_pasajes.id')
            ->whereNotNull('daily_passengers')
            ->where('daily_passengers', '!=', '')
            ->pluck('daily_passengers', 'company_name');

        $paymentQr = [
            'Sí' => EntradaEstado::where('payment_qr', true)->count(),
            'No' => EntradaEstado::where('payment_qr', false)->count(),
        ];

        $paymentBluetooth = [
            'Sí' => EntradaEstado::where('payment_bluetooth', true)->count(),
            'No' => EntradaEstado::where('payment_bluetooth', false)->count(),
        ];

        $paymentNfc = [
            'Sí' => EntradaEstado::where('payment_nfc', true)->count(),
            'No' => EntradaEstado::where('payment_nfc', false)->count(),
        ];

        $offlineSupport = [
            'Sí' => EntradaEstado::where('supports_offline', true)->count(),
            'No' => EntradaEstado::where('supports_offline', false)->count(),
        ];

        $meetingAttendance = [
            'Sí' => EmpresaPasaje::where('meeting_attendance', true)->count(),
            'No' => EmpresaPasaje::where('meeting_attendance', false)->count(),
        ];

        $attendeeCounts = EmpresaPasaje::selectRaw('company_name, attendee_count')
            ->whereNotNull('attendee_count')
            ->where('attendee_count', '>', 0)
            ->pluck('attendee_count', 'company_name');

        $totalStateEntries = EntradaEstado::count();
        $totalOfflineEntries = EntradaEstado::where('supports_offline', true)->count();

        return [
            'total' => $totalCompanies,
            'totalStateEntries' => $totalStateEntries,
            'totalOfflineEntries' => $totalOfflineEntries,
            'totalMeetingAttendance' => $meetingAttendance['Sí'],
            'companiesPerState' => $companiesPerState,
            'entriesPerCompany' => $entriesPerCompany,
            'transportUnits' => $transportUnits,
            'transportUnitsPerCompany' => $transportUnitsPerCompany,
            'affiliatedLines' => $affiliatedLines,
            'linesPerCompany' => $linesPerCompany,
            'registeredPassengersTotal' => $registeredPassengersTotal,
            'registeredPassengersPerCompany' => $registeredPassengersPerCompany,
            'dailyPassengersPerCompany' => $dailyPassengersPerCompany,
            'paymentQr' => $paymentQr,
            'paymentBluetooth' => $paymentBluetooth,
            'paymentNfc' => $paymentNfc,
            'offlineSupport' => $offlineSupport,
            'meetingAttendance' => $meetingAttendance,
            'attendeeCounts' => $attendeeCounts,
        ];
    }

    public function dashboard(): array
    {
        return array_merge($this->aggregate(), [
            'recent' => EmpresaPasaje::with('stateEntries')->latest()->take(10)->get(),
        ]);
    }

    public function pendingEntities(): int
    {
        return 0;
    }
}

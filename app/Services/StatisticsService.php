<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EncuestaEmpresa;
use App\Models\EmpresaEstado;
use App\Models\EquipoCobro;
use App\Services\Contracts\StatisticsServiceInterface;

class StatisticsService implements StatisticsServiceInterface
{
    public function aggregate(): array
    {
        $totalCompanies = EncuestaEmpresa::count();

        $companiesPerState = EmpresaEstado::selectRaw('estado_presencia, COUNT(DISTINCT encuesta_empresa_id) as count')
            ->groupBy('estado_presencia')
            ->orderByDesc('count')
            ->pluck('count', 'estado_presencia');

        $entriesPerCompany = EncuestaEmpresa::withCount('empresaEstados')
            ->get()
            ->pluck('empresa_estados_count', 'nombre_empresa')
            ->sortDesc();

        $transportUnits = EmpresaEstado::selectRaw('COALESCE(SUM(unidades_transporte), 0) as total')
            ->value('total');

        $transportUnitsPerCompany = EncuestaEmpresa::withSum('empresaEstados', 'unidades_transporte')
            ->get()
            ->pluck('empresa_estados_sum_unidades_transporte', 'nombre_empresa')
            ->map(fn($v) => (int) $v)
            ->filter(fn($v) => $v > 0)
            ->sortDesc();

        $affiliatedLines = EmpresaEstado::selectRaw('COALESCE(SUM(lineas_afiliadas), 0) as total')
            ->whereNotNull('lineas_afiliadas')
            ->value('total');

        $linesPerCompany = EncuestaEmpresa::withSum('empresaEstados', 'lineas_afiliadas')
            ->get()
            ->pluck('empresa_estados_sum_lineas_afiliadas', 'nombre_empresa')
            ->map(fn($v) => (int) $v)
            ->filter(fn($v) => $v > 0)
            ->sortDesc();

        $dailyPassengersPerCompany = EmpresaEstado::selectRaw('encuesta_empresas.nombre_empresa, SUM(COALESCE(empresa_estados.pasajeros_diarios, 0)) as total')
            ->join('encuesta_empresas', 'empresa_estados.encuesta_empresa_id', '=', 'encuesta_empresas.id')
            ->whereNotNull('empresa_estados.pasajeros_diarios')
            ->groupBy('encuesta_empresas.nombre_empresa')
            ->pluck('total', 'encuesta_empresas.nombre_empresa');

        $paymentQr = [
            'Sí' => EmpresaEstado::where('metodo_qr', true)->count(),
            'No' => EmpresaEstado::where('metodo_qr', false)->count(),
        ];

        $paymentBluetooth = [
            'Sí' => EmpresaEstado::where('metodo_bluetooth', true)->count(),
            'No' => EmpresaEstado::where('metodo_bluetooth', false)->count(),
        ];

        $paymentNfc = [
            'Sí' => EmpresaEstado::where('metodo_nfc', true)->count(),
            'No' => EmpresaEstado::where('metodo_nfc', false)->count(),
        ];

        $totalStateEntries = EmpresaEstado::count();
        $totalEquipos = EquipoCobro::count();

        return [
            'total' => $totalCompanies,
            'totalStateEntries' => $totalStateEntries,
            'totalEquipos' => $totalEquipos,
            'companiesPerState' => $companiesPerState,
            'entriesPerCompany' => $entriesPerCompany,
            'transportUnits' => $transportUnits,
            'transportUnitsPerCompany' => $transportUnitsPerCompany,
            'affiliatedLines' => $affiliatedLines,
            'linesPerCompany' => $linesPerCompany,
            'dailyPassengersPerCompany' => $dailyPassengersPerCompany,
            'paymentQr' => $paymentQr,
            'paymentBluetooth' => $paymentBluetooth,
            'paymentNfc' => $paymentNfc,
        ];
    }

    public function dashboard(): array
    {
        return array_merge($this->aggregate(), [
            'recent' => EncuestaEmpresa::with(['empresaEstados', 'equiposCobro'])->latest()->take(10)->get(),
        ]);
    }

    public function pendingEntities(): int
    {
        return 0;
    }
}

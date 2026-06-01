<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResultadosController extends Controller
{
    public function index()
    {
        return view('resultados.index', [
            'recent' => collect([]),
            'total' => 0,
            'totalStateEntries' => 0,
            'totalEquipos' => 0,
            'companiesPerState' => [],
            'entriesPerCompany' => [],
            'transportUnitsPerCompany' => [],
            'linesPerCompany' => [],
            'dailyPassengersPerCompany' => [],
            'paymentQr' => [],
            'paymentBluetooth' => [],
            'paymentNfc' => [],
        ]);
    }
}

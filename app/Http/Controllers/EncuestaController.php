<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EncuestaController extends Controller
{
    protected array $estaciones = [
        'propatria'            => 'Propatria',
        'perez-bonalde'        => 'Pérez Bonalde',
        'plaza-sucre'          => 'Plaza Sucre',
        'gato-negro'           => 'Gato Negro',
        'agua-salud'           => 'Agua Salud',
        'cano-amarillo'        => 'Caño Amarillo',
        'capitolio'            => 'Capitolio',
        'la-hoyada'            => 'La Hoyada',
        'el-silencio'          => 'El Silencio',
        'teatro'               => 'Teatro',
        'colegio-ingenieros'   => 'Colegio de Ingenieros',
        'plaza-venezuela'      => 'Plaza Venezuela',
        'sabana-grande'        => 'Sabana Grande',
        'chacaito'             => 'Chacaíto',
        'chacao'               => 'Chacao',
        'altamira'             => 'Altamira',
        'miranda'              => 'Miranda',
        'los-dos-caminos'      => 'Los Dos Caminos',
        'los-cortijos'         => 'Los Cortijos',
        'la-california'        => 'La California',
        'petare'               => 'Petare',
        'palo-verde'           => 'Palo Verde',
    ];

    public function create(?string $estacionSlug = null)
    {
        $estacion = $estacionSlug ? ($this->estaciones[$estacionSlug] ?? null) : null;

        if ($estacionSlug && !$estacion) {
            abort(404);
        }

        return view('encuesta.create', compact('estacion'));
    }

    public function store(Request $request)
    {
        $estacionSlug = $request->input('estacion_slug');

        session()->flash('registered_success', true);

        if ($estacionSlug) {
            return redirect()->route('encuesta.create.estacion', $estacionSlug);
        }

        return redirect()->route('encuesta.create');
    }
}

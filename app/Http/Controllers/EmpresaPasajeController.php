<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GuardarEmpresaPasajeRequest;
use App\Models\EncuestaEmpresa;
use Illuminate\Http\RedirectResponse;

class EmpresaPasajeController extends Controller
{
    public function create(): \Illuminate\View\View
    {
        $states = [
            'Amazonas', 'Anzoátegui', 'Apure', 'Aragua', 'Barinas',
            'Bolívar', 'Carabobo', 'Cojedes', 'Delta Amacuro', 'Distrito Capital',
            'Falcón', 'Guárico', 'Lara', 'La Guaira', 'Mérida',
            'Miranda', 'Monagas', 'Nueva Esparta', 'Portuguesa', 'Sucre',
            'Táchira', 'Trujillo', 'Yaracuy', 'Zulia',
        ];

        return view('empresa-pasaje.create', compact('states'));
    }

    public function store(GuardarEmpresaPasajeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $stateEntries = $data['state_entries'];
        unset($data['state_entries']);

        $equipos = $data['equipos'] ?? [];
        unset($data['equipos']);

        $booleanFields = ['metodo_qr', 'metodo_bluetooth', 'metodo_nfc'];
        foreach ($stateEntries as &$entry) {
            foreach ($booleanFields as $field) {
                if (isset($entry[$field])) {
                    $entry[$field] = filter_var($entry[$field], FILTER_VALIDATE_BOOLEAN);
                }
            }
        }
        unset($entry);

        $form = EncuestaEmpresa::create($data);

        foreach ($stateEntries as $entry) {
            $rutas = $entry['rutas'] ?? [];
            unset($entry['rutas']);

            $stateEntry = $form->empresaEstados()->create($entry);

            foreach ($rutas as $ruta) {
                $stateEntry->rutas()->create($ruta);
            }
        }

        foreach ($equipos as $equipo) {
            $form->equiposCobro()->create($equipo);
        }

        session()->flash('registered_success', true);

        return redirect()->route('empresa-pasaje.create');
    }
}

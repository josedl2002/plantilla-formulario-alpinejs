<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\GuardarEmpresaPasajeRequest;
use App\Models\EmpresaPasaje;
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

        $booleanFields = ['payment_qr', 'payment_bluetooth', 'payment_nfc', 'supports_offline'];
        $stateEntries = $data['state_entries'];
        unset($data['state_entries']);

        foreach ($stateEntries as &$entry) {
            foreach ($booleanFields as $field) {
                $entry[$field] = filter_var($entry[$field] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
        }
        unset($entry);

        $form = EmpresaPasaje::create($data);

        foreach ($stateEntries as $entry) {
            $form->stateEntries()->create($entry);
        }

        session()->flash('registered_success', true);

        return redirect()->route('empresa-pasaje.create');
    }
}

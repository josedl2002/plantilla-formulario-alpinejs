<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StorePassengerCompanyFormRequest;
use App\Models\PassengerCompanyForm;
use Illuminate\Http\RedirectResponse;

class PassengerCompanyFormController extends Controller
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

        return view('passenger-company.create', compact('states'));
    }

    public function store(StorePassengerCompanyFormRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $stateEntries = $data['state_entries'];
        unset($data['state_entries']);

        $booleanFields = ['payment_qr', 'payment_bluetooth', 'payment_nfc', 'supports_offline'];
        foreach ($stateEntries as &$entry) {
            foreach ($booleanFields as $field) {
                $entry[$field] = filter_var($entry[$field] ?? false, FILTER_VALIDATE_BOOLEAN);
            }
        }
        unset($entry);

        $form = PassengerCompanyForm::create($data);

        foreach ($stateEntries as $entry) {
            $form->stateEntries()->create($entry);
        }

        session()->flash('registered_success', true);

        return redirect()->route('passenger-company.create');
    }
}

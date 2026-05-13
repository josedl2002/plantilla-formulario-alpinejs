<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransportDiagnosticFormRequest;
use App\Models\Entity;
use App\Models\TransportDiagnosticForm;
use Illuminate\Http\RedirectResponse;

class TransportDiagnosticFormController extends Controller
{
    public function create(): \Illuminate\View\View
    {
        $registeredEntities = TransportDiagnosticForm::pluck('entity_name');

        $entities = Entity::where('active', true)
            ->whereNotIn('name', $registeredEntities)
            ->orderBy('name')
            ->pluck('name', 'name');

        return view('diagnostic.create', compact('entities'));
    }

    public function store(StoreTransportDiagnosticFormRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('entity_logo_path')) {
            $file = $request->file('entity_logo_path');
            abort_unless(
                in_array($file->extension(), ['png', 'jpg', 'jpeg'], true),
                422,
                'El logo debe ser formato PNG, JPG o JPEG.'
            );
            abort_unless(
                $file->getSize() <= 2048000,
                422,
                'El logo no debe superar los 2MB.'
            );
            $data['entity_logo_path'] = $file->store('logos', 'public');
        }

        $countFields = ['backend_count', 'frontend_count', 'database_count', 'fullstack_count', 'cybersecurity_count'];
        foreach ($countFields as $field) {
            $data[$field] = $data[$field] ?? 0;
        }

        TransportDiagnosticForm::create($data);

        session()->flash('registered_success', true);

        return redirect()->route('diagnostic.create');
    }
}
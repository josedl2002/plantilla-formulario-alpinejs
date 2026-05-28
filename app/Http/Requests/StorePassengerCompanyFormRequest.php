<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePassengerCompanyFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'contact_phone' => ['nullable', 'string', 'regex:/^0?[0-9]{10,11}$/'],
            'observations' => 'nullable|string|max:2000',
            'meeting_attendance' => 'nullable|boolean',
            'attendee_count' => 'nullable|integer|min:0|max:999',

            'state_entries' => 'required|array|min:1',
            'state_entries.*.state' => 'required|string|max:255',
            'state_entries.*.transport_units' => 'nullable|integer|min:0',
            'state_entries.*.affiliated_lines' => 'nullable|string|max:255',
            'state_entries.*.registered_passengers' => 'nullable|integer|min:0',
            'state_entries.*.daily_passengers' => 'nullable|string|max:255',
            'state_entries.*.payment_qr' => 'nullable|boolean',
            'state_entries.*.payment_bluetooth' => 'nullable|boolean',
            'state_entries.*.payment_nfc' => 'nullable|boolean',
            'state_entries.*.supports_offline' => 'nullable|boolean',
            'state_entries.*.description' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'company_name.required' => 'El nombre de la empresa es obligatorio.',
            'company_name.max' => 'El nombre de la empresa no debe exceder :max caracteres.',
            'contact_name.max' => 'El nombre del contacto no debe exceder :max caracteres.',
            'contact_phone.regex' => 'El teléfono debe tener entre 10 u 11 dígitos (ej: 04127778899).',
            'observations.max' => 'Las observaciones no deben exceder :max caracteres.',
            'attendee_count.integer' => 'La cantidad de personas debe ser un número entero.',
            'attendee_count.min' => 'La cantidad de personas no puede ser negativa.',
            'state_entries.required' => 'Debe agregar al menos una entrada por estado.',
            'state_entries.*.state.required' => 'El estado es obligatorio en cada entrada.',
            'state_entries.*.transport_units.integer' => 'Las unidades de transporte deben ser un número entero.',
            'state_entries.*.registered_passengers.integer' => 'Los pasajeros registrados deben ser un número entero.',
            'state_entries.*.description.max' => 'La descripción no debe exceder :max caracteres.',
        ];
    }
}

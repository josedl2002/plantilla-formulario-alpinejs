<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuardarEmpresaPasajeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_empresa' => 'required|string|max:255',
            'rif' => ['required', 'string', 'max:20', 'regex:/^[Jj]-?\d{8,9}-?\d$/'],
            'nombre_comercial' => 'nullable|string|max:255',
            'contacto' => 'nullable|string|max:255',
            'telefono' => ['nullable', 'string', 'regex:/^0?[0-9]{10,11}$/'],
            'correo_electronico' => 'nullable|email|max:255',
            'observacion' => 'nullable|string|max:5000',
            'propuesta_comunicacion' => 'nullable|string|max:10000',
            'estrategias_comunicacion' => 'nullable|string|max:10000',
            'estrategias_comerciales' => 'nullable|string|max:10000',
            'seguridad_operacional' => 'nullable|string|max:10000',

            'state_entries' => 'required|array|min:1',
            'state_entries.*.estado_presencia' => 'required|string|max:255',
            'state_entries.*.lineas_afiliadas' => 'nullable|integer|min:0',
            'state_entries.*.unidades_transporte' => 'nullable|integer|min:0',
            'state_entries.*.pasajeros_diarios' => 'nullable|integer|min:0',
            'state_entries.*.metodo_qr' => 'nullable|boolean',
            'state_entries.*.metodo_bluetooth' => 'nullable|boolean',
            'state_entries.*.metodo_nfc' => 'nullable|boolean',

            'state_entries.*.rutas' => 'nullable|array',
            'state_entries.*.rutas.*.nombre_codigo' => 'required_with:state_entries.*.rutas|string|max:255',
            'state_entries.*.rutas.*.origen' => 'required_with:state_entries.*.rutas|string|max:255',
            'state_entries.*.rutas.*.destino' => 'required_with:state_entries.*.rutas|string|max:255',

            'equipos' => 'nullable|array',
            'equipos.*.marca' => 'required_with:equipos|string|max:255',
            'equipos.*.modelo' => 'required_with:equipos|string|max:255',
            'equipos.*.numero_serie' => 'required_with:equipos|string|max:255',
            'equipos.*.id_interno' => 'nullable|string|max:255',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $entries = $this->input('state_entries', []);
            $states = array_map(fn($e) => $e['estado_presencia'] ?? null, $entries);
            $states = array_filter($states);

            if (count($states) !== count(array_unique($states))) {
                $validator->errors()->add(
                    'state_entries',
                    'No puede seleccionar el mismo estado más de una vez.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'nombre_empresa.required' => 'El nombre de la empresa es obligatorio.',
            'rif.required' => 'El RIF es obligatorio.',
            'rif.regex' => 'El RIF debe tener el formato: J-00000000-0.',
            'contacto.max' => 'El nombre del contacto no debe exceder :max caracteres.',
            'telefono.regex' => 'El teléfono debe tener entre 10 u 11 dígitos (ej: 04127778899).',
            'correo_electronico.email' => 'Debe ingresar un correo electrónico válido.',
            'observacion.max' => 'Las observaciones no deben exceder :max caracteres.',
            'propuesta_comunicacion.max' => 'La propuesta no debe exceder :max caracteres.',
            'estrategias_comunicacion.max' => 'Las estrategias de comunicación no deben exceder :max caracteres.',
            'estrategias_comerciales.max' => 'Las estrategias comerciales no deben exceder :max caracteres.',
            'seguridad_operacional.max' => 'La seguridad operacional no debe exceder :max caracteres.',
            'state_entries.required' => 'Debe agregar al menos una entrada por estado.',
            'state_entries.*.estado_presencia.required' => 'El estado es obligatorio en cada entrada.',
            'state_entries.*.lineas_afiliadas.integer' => 'Las líneas afiliadas deben ser un número entero.',
            'state_entries.*.unidades_transporte.integer' => 'Las unidades de transporte deben ser un número entero.',
            'state_entries.*.pasajeros_diarios.integer' => 'Los pasajeros diarios deben ser un número entero.',
            'state_entries.*.rutas.*.nombre_codigo.required_with' => 'El nombre/código de la ruta es obligatorio.',
            'state_entries.*.rutas.*.origen.required_with' => 'El origen de la ruta es obligatorio.',
            'state_entries.*.rutas.*.destino.required_with' => 'El destino de la ruta es obligatorio.',
            'equipos.*.marca.required_with' => 'La marca del equipo es obligatoria.',
            'equipos.*.modelo.required_with' => 'El modelo del equipo es obligatorio.',
            'equipos.*.numero_serie.required_with' => 'El número de serie del equipo es obligatorio.',
        ];
    }
}

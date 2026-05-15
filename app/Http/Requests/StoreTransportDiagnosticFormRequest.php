<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTransportDiagnosticFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // 1. General de la Entidad
            'entity_name' => 'required|string|max:255|exists:entities,name|unique:transport_diagnostic_forms,entity_name',
            'transport_type' => 'required|in:Terrestre,Aéreo,Acuático,Multimodal',
            'country_region' => ['required', 'string', Rule::in(array_keys(config('countries')))],
            'authority_name' => 'required|string|max:255',
            'authority_position' => 'nullable|string|max:255',
            'authority_email' => 'nullable|email|max:255',
            'authority_phone' => ['nullable', 'string', 'regex:/^0?[0-9]{10,11}$/'],
            'geo_distribution' => 'nullable|string|max:1000',
            'has_situational_room_general' => 'nullable|boolean',
            'situational_room_locations' => 'required_if:has_situational_room_general,1|nullable|string|max:1000',
            'room_responsible_name' => 'required_if:has_situational_room_general,1|nullable|string|max:255',
            'room_responsible_phone' => ['required_if:has_situational_room_general,1', 'nullable', 'string', 'regex:/^0?[0-9]{10,11}$/'],
            'room_responsible_email' => 'required_if:has_situational_room_general,1|nullable|email|max:255',
            'entity_logo_path' => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
            'entity_email' => 'nullable|email|max:255',
            'entity_phone' => ['nullable', 'string', 'regex:/^0?[0-9]{10,11}$/'],

            // 2. Existencia de Sala Situacional
            'has_situational_room' => 'nullable|boolean',
            'room_name' => 'required_if:has_situational_room,1|nullable|string|max:255',
            'room_year' => 'required_if:has_situational_room,1|nullable|integer|min:1990|max:2030',
            'room_operates_24_7' => 'required_if:has_situational_room,1|nullable|boolean',

            // 3. Gestión y Seguimiento
            'continuous_monitoring' => 'nullable|boolean',
            'update_frequency' => 'nullable|in:Tiempo real,Cada hora,Diaria,Semanal,Mensual,Otra',
            'monitored_data_types' => 'nullable|string|max:1000',

            // 4. Indicadores
            'has_indicators' => 'nullable|boolean',
            'indicator_types' => 'required_if:has_indicators,1|nullable|string|max:1000',
            'indicator_examples' => 'required_if:has_indicators,1|nullable|string|max:1000',
            'indicators_standardized' => 'required_if:has_indicators,1|nullable|in:Sí,No,Parcial',
            'indicators' => 'required_if:has_indicators,1|nullable|json|max:5000',
            'dashboard_visualization' => 'required_if:has_indicators,1|nullable|boolean',

            // 5. Tecnología
            'systems_used' => 'nullable|string|max:1000',
            'integration_level' => 'nullable|in:Nulo,Bajo,Medio,Alto,Total',
            'technologies_used' => 'nullable|string|max:1000',
            'data_centralized' => 'nullable|boolean',
            'tech_data_real_time' => 'nullable|in:Sí,No,Parcial',
            'langs_frameworks' => 'nullable|string|max:1000',
            'has_public_api' => 'nullable|boolean',
            'api_documentation_url' => 'required_if:has_public_api,1|nullable|string|max:500|url',
            'metadata_automation' => 'nullable|boolean',
            'has_etl' => 'nullable|boolean',
            'etl_tools' => 'required_if:has_etl,1|nullable|string|max:255',
            'electricity_status' => 'nullable|in:Mala,Regular,Buena',
            'internet_status' => 'nullable|in:Mala,Regular,Buena',
            'has_generator' => 'nullable|boolean',
            'bandwidth' => 'nullable|string|max:100',

            // 6. Interoperabilidad
            'shares_data' => 'nullable|boolean',
            'interop_standards' => 'nullable|boolean',
            'interop_standards_list' => 'required_if:interop_standards,1|nullable|string|max:1000',
            'interop_limitations' => 'nullable|string|max:1000',
            'interop_knowledge_level' => 'nullable|in:Nulo,Básico,Intermedio,Avanzado',

            // 7. Talento Humano
            'backend_count' => 'nullable|integer|min:0',
            'backend_level' => 'nullable|in:Nulo,Básico,Intermedio,Avanzado',
            'frontend_count' => 'nullable|integer|min:0',
            'frontend_level' => 'nullable|in:Nulo,Básico,Intermedio,Avanzado',
            'database_count' => 'nullable|integer|min:0',
            'database_level' => 'nullable|in:Nulo,Básico,Intermedio,Avanzado',
            'fullstack_count' => 'nullable|integer|min:0',
            'fullstack_level' => 'nullable|in:Nulo,Básico,Intermedio,Avanzado',
            'cybersecurity_count' => 'nullable|integer|min:0',
            'cybersecurity_level' => 'nullable|in:Nulo,Básico,Intermedio,Avanzado',
            'training_availability' => 'nullable|in:Inmediata,3-6 meses,6-12 meses,No disponible',

            // 8. Gobernanza y Seguridad
            'data_policies' => 'nullable|boolean',
            'governance_notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            // Mensajes generales
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser una cadena de texto.',
            'numeric' => 'El campo :attribute debe ser numérico.',
            'max.numeric' => 'El campo :attribute no debe ser mayor que :max.',
            'max.string' => 'El campo :attribute no debe exceder :max caracteres.',
            'max.file' => 'El archivo :attribute no debe superar los :max KB.',
            'min.numeric' => 'El campo :attribute debe ser al menos :min.',
            'min.string' => 'El campo :attribute debe tener al menos :min caracteres.',
            'email' => 'El campo :attribute debe ser un correo electrónico válido.',
            'url' => 'El campo :attribute debe ser una URL válida.',
            'in' => 'La opción seleccionada en :attribute no es válida.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'boolean' => 'El campo :attribute debe ser verdadero o falso.',
            'file' => 'El campo :attribute debe ser un archivo.',
            'mimes' => 'El archivo :attribute debe ser de tipo: :values.',

            // Mensaje genérico para required_if
            'required_if' => 'Este campo es obligatorio cuando la opción anterior está habilitada.',

            // Sección 1 - General de la Entidad
            'entity_name.required' => 'El nombre de la entidad es obligatorio.',
            'entity_name.max' => 'El nombre de la entidad no debe exceder :max caracteres.',
            'entity_name.unique' => 'Este ente ya se encuentra registrado en el sistema.',
            'entity_name.exists' => 'La entidad seleccionada no es válida.',
            'transport_type.required' => 'El tipo de transporte es obligatorio.',
            'transport_type.in' => 'El tipo de transporte seleccionado no es válido.',
            'country_region.required' => 'El país o región es obligatorio.',
            'country_region.in' => 'El país seleccionado no es válido.',
            'authority_name.required' => 'El nombre de la máxima autoridad es obligatorio.',
            'authority_name.max' => 'El nombre de la autoridad no debe exceder :max caracteres.',
            'authority_position.max' => 'El cargo no debe exceder :max caracteres.',
            'authority_email.email' => 'El correo de la autoridad debe ser válido.',
            'authority_email.max' => 'El correo de la autoridad no debe exceder :max caracteres.',
            'authority_phone.regex' => 'El teléfono debe tener entre 10 u 11 dígitos (ej: 04127778899 o 4127778899).',
            'geo_distribution.max' => 'La distribución geográfica no debe exceder :max caracteres.',
            'situational_room_locations.required_if' => 'La ubicación de salas es requerida cuando se posee sala situacional.',
            'situational_room_locations.max' => 'La ubicación de salas no debe exceder :max caracteres.',
            'room_responsible_name.required_if' => 'El nombre del responsable es requerido cuando se posee sala situacional.',
            'room_responsible_name.max' => 'El nombre del responsable no debe exceder :max caracteres.',
            'room_responsible_phone.required_if' => 'El teléfono del responsable es requerido cuando se posee sala situacional.',
            'room_responsible_phone.regex' => 'El teléfono del responsable debe tener entre 10 u 11 dígitos (ej: 04127778899 o 4127778899).',
            'room_responsible_email.required_if' => 'El correo del responsable es requerido cuando se posee sala situacional.',
            'room_responsible_email.email' => 'El correo del responsable debe ser válido.',
            'room_responsible_email.max' => 'El correo del responsable no debe exceder :max caracteres.',
            'entity_email.email' => 'El correo institucional debe ser válido.',
            'entity_email.max' => 'El correo institucional no debe exceder :max caracteres.',
            'entity_phone.regex' => 'El teléfono institucional debe tener entre 10 u 11 dígitos (ej: 04127778899 o 4127778899).',
            'entity_logo_path.file' => 'El logo debe ser un archivo.',
            'entity_logo_path.mimes' => 'El logo debe ser formato PNG, JPG o JPEG.',
            'entity_logo_path.max' => 'El logo no debe superar los 2MB.',

            // Sección 2 - Existencia de Sala Situacional
            'room_name.required_if' => 'El nombre de la sala es requerido cuando se posee sala situacional activa.',
            'room_name.max' => 'El nombre de la sala no debe exceder :max caracteres.',
            'room_year.required_if' => 'El año de implementación es requerido cuando se posee sala situacional activa.',
            'room_year.min' => 'El año debe ser al menos :min.',
            'room_year.max' => 'El año no debe ser mayor que :max.',
            'room_year.integer' => 'El año debe ser un número entero.',
            'room_operates_24_7.required_if' => 'Indique si la sala opera 24/7.',

            // Sección 3 - Gestión y Seguimiento
            'update_frequency.in' => 'La frecuencia de actualización seleccionada no es válida.',
            'monitored_data_types.max' => 'Los tipos de datos monitoreados no deben exceder :max caracteres.',

            // Sección 4 - Indicadores
            'indicator_types.required_if' => 'Los tipos de indicadores son requeridos cuando se poseen indicadores.',
            'indicator_types.max' => 'Los tipos de indicadores no deben exceder :max caracteres.',
            'indicator_examples.required_if' => 'Los ejemplos de indicadores son requeridos cuando se poseen indicadores.',
            'indicator_examples.max' => 'Los ejemplos de indicadores no deben exceder :max caracteres.',
            'indicators_standardized.required_if' => 'Indique si los indicadores están estandarizados.',
            'indicators_standardized.in' => 'La opción de indicadores estandarizados no es válida.',
            'indicators.required_if' => 'El detalle de indicadores es requerido cuando se poseen indicadores.',
            'indicators.max' => 'El detalle de indicadores no debe exceder :max caracteres.',
            'dashboard_visualization.required_if' => 'Indique si hay visualización en dashboards.',

            // Sección 5 - Tecnología
            'systems_used.max' => 'Los sistemas utilizados no deben exceder :max caracteres.',
            'integration_level.in' => 'El nivel de integración seleccionado no es válido.',
            'technologies_used.max' => 'Las tecnologías utilizadas no deben exceder :max caracteres.',
            'tech_data_real_time.in' => 'La opción de datos en tiempo real no es válida.',
            'langs_frameworks.max' => 'Los lenguajes y frameworks no deben exceder :max caracteres.',
            'api_documentation_url.required_if' => 'La URL de documentación es requerida cuando se tiene API pública.',
            'api_documentation_url.max' => 'La URL de documentación no debe exceder :max caracteres.',
            'api_documentation_url.url' => 'La URL de documentación debe ser válida.',
            'etl_tools.required_if' => 'Las herramientas ETL son requeridas cuando se tienen procesos ETL.',
            'etl_tools.max' => 'Las herramientas ETL no deben exceder :max caracteres.',
            'electricity_status.in' => 'El estado de electricidad seleccionado no es válido.',
            'internet_status.in' => 'El estado del internet seleccionado no es válido.',
            'bandwidth.max' => 'El ancho de banda no debe exceder :max caracteres.',

            // Sección 6 - Interoperabilidad
            'interop_standards_list.required_if' => 'La lista de estándares es requerida cuando existen estándares aplicados.',
            'interop_standards_list.max' => 'La lista de estándares no debe exceder :max caracteres.',
            'interop_limitations.max' => 'Las limitaciones de interoperabilidad no deben exceder :max caracteres.',
            'interop_knowledge_level.in' => 'El nivel de conocimiento en interoperabilidad no es válido.',

            // Sección 7 - Talento Humano
            'backend_count.integer' => 'La cantidad de personal backend debe ser un número entero.',
            'backend_count.min' => 'La cantidad de personal backend no puede ser negativa.',
            'backend_level.in' => 'El nivel de conocimiento de backend no es válido.',
            'frontend_count.integer' => 'La cantidad de personal frontend debe ser un número entero.',
            'frontend_count.min' => 'La cantidad de personal frontend no puede ser negativa.',
            'frontend_level.in' => 'El nivel de conocimiento de frontend no es válido.',
            'database_count.integer' => 'La cantidad de personal de base de datos debe ser un número entero.',
            'database_count.min' => 'La cantidad de personal de base de datos no puede ser negativa.',
            'database_level.in' => 'El nivel de conocimiento de base de datos no es válido.',
            'fullstack_count.integer' => 'La cantidad de personal full stack debe ser un número entero.',
            'fullstack_count.min' => 'La cantidad de personal full stack no puede ser negativa.',
            'fullstack_level.in' => 'El nivel de conocimiento de full stack no es válido.',
            'cybersecurity_count.integer' => 'La cantidad de personal de ciberseguridad debe ser un número entero.',
            'cybersecurity_count.min' => 'La cantidad de personal de ciberseguridad no puede ser negativa.',
            'cybersecurity_level.in' => 'El nivel de conocimiento de ciberseguridad no es válido.',
            'training_availability.in' => 'La disponibilidad para formación seleccionada no es válida.',

            // Sección 8 - Gobernanza y Seguridad
            'governance_notes.max' => 'Las notas de gobernanza no deben exceder :max caracteres.',
        ];
    }
    
}
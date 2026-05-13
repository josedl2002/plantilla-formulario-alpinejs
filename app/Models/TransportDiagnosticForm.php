<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransportDiagnosticForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_name',
        'transport_type',
        'country_region',
        'authority_name',
        'authority_position',
        'authority_email',
        'authority_phone',
        'geo_distribution',
        'has_situational_room_general',
        'situational_room_locations',
        'room_responsible_name',
        'room_responsible_phone',
        'room_responsible_email',
        'entity_logo_path',
        'entity_email',
        'entity_phone',
        'has_situational_room',
        'room_name',
        'room_year',
        'room_operates_24_7',
        'room_sectors',
        'continuous_monitoring',
        'update_frequency',
        'monitored_data_types',
        'has_indicators',
        'indicator_types',
        'indicator_examples',
        'indicators_standardized',
        'indicators',
        'dashboard_visualization',
        'systems_used',
        'integration_level',
        'technologies_used',
        'data_centralized',
        'tech_data_real_time',
        'langs_frameworks',
        'has_public_api',
        'api_documentation_url',
        'metadata_automation',
        'has_etl',
        'etl_tools',
        'shares_data',
        'interop_standards',
        'interop_standards_list',
        'interop_limitations',
        'backend_count',
        'backend_level',
        'frontend_count',
        'frontend_level',
        'database_count',
        'database_level',
        'fullstack_count',
        'fullstack_level',
        'cybersecurity_count',
        'cybersecurity_level',
        'training_availability',
        'data_policies',
        'governance_notes',
    ];

    protected $casts = [
        'has_situational_room_general' => 'boolean',
        'has_situational_room' => 'boolean',
        'room_operates_24_7' => 'boolean',
        'continuous_monitoring' => 'boolean',
        'has_indicators' => 'boolean',
        'dashboard_visualization' => 'boolean',
        'data_centralized' => 'boolean',
        'has_public_api' => 'boolean',
        'metadata_automation' => 'boolean',
        'has_etl' => 'boolean',
        'shares_data' => 'boolean',
        'interop_standards' => 'boolean',
        'data_policies' => 'boolean',
        'room_year' => 'integer',
        'backend_count' => 'integer',
        'frontend_count' => 'integer',
        'database_count' => 'integer',
        'fullstack_count' => 'integer',
        'cybersecurity_count' => 'integer',
    ];
}
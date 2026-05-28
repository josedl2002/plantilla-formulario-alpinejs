<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyStateEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'passenger_company_form_id',
        'state',
        'transport_units',
        'affiliated_lines',
        'registered_passengers',
        'daily_passengers',
        'payment_qr',
        'payment_bluetooth',
        'payment_nfc',
        'supports_offline',
        'description',
    ];

    protected $casts = [
        'transport_units' => 'integer',
        'registered_passengers' => 'integer',
        'payment_qr' => 'boolean',
        'payment_bluetooth' => 'boolean',
        'payment_nfc' => 'boolean',
        'supports_offline' => 'boolean',
    ];

    public function passengerCompanyForm(): BelongsTo
    {
        return $this->belongsTo(PassengerCompanyForm::class);
    }
}

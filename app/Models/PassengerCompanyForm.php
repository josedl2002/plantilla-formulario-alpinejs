<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PassengerCompanyForm extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'company_name',
        'contact_name',
        'contact_phone',
        'observations',
        'meeting_attendance',
        'attendee_count',
    ];

    protected $casts = [
        'meeting_attendance' => 'boolean',
        'attendee_count' => 'integer',
    ];

    public function stateEntries(): HasMany
    {
        return $this->hasMany(CompanyStateEntry::class);
    }
}

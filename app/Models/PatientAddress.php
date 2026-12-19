<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientAddress extends TenantModel
{
    protected $table = 'patient_addresses';

    protected $fillable = ['patient_id', 'type', 'line_1', 'line_2', 'city', 'state', 'postal_code', 'country_code'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}

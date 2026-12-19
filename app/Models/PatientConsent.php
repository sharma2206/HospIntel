<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientConsent extends TenantModel
{
    protected $table = 'patient_consents';

    protected $fillable = ['patient_id', 'purpose', 'status', 'recorded_at', 'expires_at'];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'immutable_datetime',
            'expires_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}

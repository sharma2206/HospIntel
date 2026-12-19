<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientAllergy extends TenantModel
{
    protected $table = 'patient_allergies';

    protected $fillable = ['patient_id', 'substance', 'reaction', 'severity', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientContact extends TenantModel
{
    protected $table = 'patient_contacts';

    protected $fillable = ['patient_id', 'name', 'relationship', 'phone', 'email'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }
}

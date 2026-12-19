<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Diagnosis extends TenantModel
{
    protected $table = 'diagnoses';

    protected $fillable = ['encounter_id', 'diagnosis_code_id', 'type', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function diagnosisCode(): BelongsTo
    {
        return $this->belongsTo(DiagnosisCode::class, 'diagnosis_code_id');
    }
}

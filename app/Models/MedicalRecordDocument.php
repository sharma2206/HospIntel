<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalRecordDocument extends TenantModel
{
    protected $table = 'medical_record_documents';

    protected $fillable = ['patient_id', 'encounter_id', 'storage_reference', 'content_hash', 'type', 'version'];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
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

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }
}

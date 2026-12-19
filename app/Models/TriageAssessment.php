<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TriageAssessment extends TenantModel
{
    protected $table = 'triage_assessments';

    protected $fillable = ['emergency_encounter_id', 'assessed_by', 'acuity', 'observations', 'assessed_at'];

    protected function casts(): array
    {
        return [
            'acuity' => 'integer',
            'assessed_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function emergencyEncounter(): BelongsTo
    {
        return $this->belongsTo(EmergencyEncounter::class, 'emergency_encounter_id');
    }

    public function assessedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }
}

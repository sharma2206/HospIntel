<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmergencyEncounter extends TenantModel
{
    protected $table = 'emergency_encounters';

    protected $fillable = ['encounter_id', 'arrival_at', 'arrival_mode', 'status'];

    protected function casts(): array
    {
        return [
            'arrival_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function triageAssessments(): HasMany
    {
        return $this->hasMany(TriageAssessment::class, 'emergency_encounter_id');
    }
}

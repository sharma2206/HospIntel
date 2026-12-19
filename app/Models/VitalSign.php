<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VitalSign extends TenantModel
{
    protected $table = 'vital_signs';

    protected $fillable = ['encounter_id', 'recorded_by', 'type', 'value', 'unit', 'recorded_at'];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:4',
            'recorded_at' => 'immutable_datetime',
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

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

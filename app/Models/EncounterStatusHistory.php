<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EncounterStatusHistory extends TenantModel
{
    protected $table = 'encounter_status_histories';

    protected $fillable = ['encounter_id', 'actor_id', 'from_status', 'to_status'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Historical records are append-only.'));
        static::deleting(fn () => throw new \LogicException('Historical records are append-only.'));
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BedTransfer extends TenantModel
{
    protected $table = 'bed_transfers';

    protected $fillable = ['admission_id', 'from_bed_id', 'to_bed_id', 'actor_id', 'transferred_at', 'reason'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Historical records are append-only.'));
        static::deleting(fn () => throw new \LogicException('Historical records are append-only.'));
    }

    protected function casts(): array
    {
        return [
            'transferred_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'admission_id');
    }

    public function fromBed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'from_bed_id');
    }

    public function toBed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'to_bed_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}

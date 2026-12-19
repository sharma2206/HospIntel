<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends TenantModel
{
    protected $table = 'prescriptions';

    protected $fillable = ['encounter_id', 'prescribed_by', 'status', 'prescribed_at'];

    protected function casts(): array
    {
        return [
            'prescribed_at' => 'immutable_datetime',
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

    public function prescribedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prescribed_by');
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'prescription_id');
    }

    public function dispensations(): HasMany
    {
        return $this->hasMany(Dispensation::class, 'prescription_id');
    }
}

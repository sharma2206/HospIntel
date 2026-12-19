<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dispensation extends TenantModel
{
    protected $table = 'dispensations';

    protected $fillable = ['prescription_id', 'store_id', 'dispensed_by', 'status', 'idempotency_key', 'dispensed_at'];

    protected function casts(): array
    {
        return [
            'dispensed_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class, 'prescription_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function dispensedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dispensed_by');
    }

    public function dispensationItems(): HasMany
    {
        return $this->hasMany(DispensationItem::class, 'dispensation_id');
    }
}

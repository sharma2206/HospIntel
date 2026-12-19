<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Specimen extends TenantModel
{
    protected $table = 'specimens';

    protected $fillable = ['lab_order_item_id', 'barcode', 'type', 'status', 'collected_at'];

    protected function casts(): array
    {
        return [
            'collected_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function labOrderItem(): BelongsTo
    {
        return $this->belongsTo(LabOrderItem::class, 'lab_order_item_id');
    }

    public function specimenStatusHistories(): HasMany
    {
        return $this->hasMany(SpecimenStatusHistory::class, 'specimen_id');
    }
}

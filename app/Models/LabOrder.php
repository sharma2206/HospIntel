<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabOrder extends TenantModel
{
    protected $table = 'lab_orders';

    protected $fillable = ['encounter_id', 'clinical_order_id', 'status', 'ordered_at'];

    protected function casts(): array
    {
        return [
            'ordered_at' => 'immutable_datetime',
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

    public function clinicalOrder(): BelongsTo
    {
        return $this->belongsTo(ClinicalOrder::class, 'clinical_order_id');
    }

    public function labOrderItems(): HasMany
    {
        return $this->hasMany(LabOrderItem::class, 'lab_order_id');
    }
}

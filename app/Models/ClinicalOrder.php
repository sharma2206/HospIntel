<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClinicalOrder extends TenantModel
{
    protected $table = 'clinical_orders';

    protected $fillable = ['encounter_id', 'ordered_by', 'status', 'ordered_at'];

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

    public function orderedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ordered_by');
    }

    public function clinicalOrderItems(): HasMany
    {
        return $this->hasMany(ClinicalOrderItem::class, 'clinical_order_id');
    }

    public function labOrders(): HasMany
    {
        return $this->hasMany(LabOrder::class, 'clinical_order_id');
    }
}

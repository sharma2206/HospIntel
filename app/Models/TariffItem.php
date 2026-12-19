<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TariffItem extends TenantModel
{
    protected $table = 'tariff_items';

    protected $fillable = ['tariff_plan_id', 'service_id', 'price', 'effective_from', 'effective_until'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:4',
            'effective_from' => 'immutable_datetime',
            'effective_until' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function tariffPlan(): BelongsTo
    {
        return $this->belongsTo(TariffPlan::class, 'tariff_plan_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}

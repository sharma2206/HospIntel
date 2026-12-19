<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TariffPlan extends TenantModel
{
    protected $table = 'tariff_plans';

    protected $fillable = ['code', 'name', 'currency', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function tariffItems(): HasMany
    {
        return $this->hasMany(TariffItem::class, 'tariff_plan_id');
    }
}

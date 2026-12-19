<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabTest extends TenantModel
{
    protected $table = 'lab_tests';

    protected $fillable = ['service_id', 'code', 'name', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function labTestParameters(): HasMany
    {
        return $this->hasMany(LabTestParameter::class, 'lab_test_id');
    }

    public function labOrderItems(): HasMany
    {
        return $this->hasMany(LabOrderItem::class, 'lab_test_id');
    }
}

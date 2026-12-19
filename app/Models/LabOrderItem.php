<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabOrderItem extends TenantModel
{
    protected $table = 'lab_order_items';

    protected $fillable = ['lab_order_id', 'lab_test_id', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function labOrder(): BelongsTo
    {
        return $this->belongsTo(LabOrder::class, 'lab_order_id');
    }

    public function labTest(): BelongsTo
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id');
    }

    public function specimens(): HasMany
    {
        return $this->hasMany(Specimen::class, 'lab_order_item_id');
    }

    public function labResults(): HasMany
    {
        return $this->hasMany(LabResult::class, 'lab_order_item_id');
    }
}

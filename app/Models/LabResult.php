<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabResult extends TenantModel
{
    protected $table = 'lab_results';

    protected $fillable = ['lab_order_item_id', 'lab_test_parameter_id', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function labOrderItem(): BelongsTo
    {
        return $this->belongsTo(LabOrderItem::class, 'lab_order_item_id');
    }

    public function labTestParameter(): BelongsTo
    {
        return $this->belongsTo(LabTestParameter::class, 'lab_test_parameter_id');
    }

    public function labResultVersions(): HasMany
    {
        return $this->hasMany(LabResultVersion::class, 'lab_result_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabTestParameter extends TenantModel
{
    protected $table = 'lab_test_parameters';

    protected $fillable = ['lab_test_id', 'code', 'name', 'unit'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function labTest(): BelongsTo
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id');
    }

    public function labReferenceRanges(): HasMany
    {
        return $this->hasMany(LabReferenceRange::class, 'lab_test_parameter_id');
    }

    public function labResults(): HasMany
    {
        return $this->hasMany(LabResult::class, 'lab_test_parameter_id');
    }

    public function criticalValueRules(): HasMany
    {
        return $this->hasMany(CriticalValueRule::class, 'lab_test_parameter_id');
    }
}

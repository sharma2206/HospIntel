<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabReferenceRange extends TenantModel
{
    protected $table = 'lab_reference_ranges';

    protected $fillable = ['lab_test_parameter_id', 'sex', 'min_age_days', 'max_age_days', 'lower_bound', 'upper_bound'];

    protected function casts(): array
    {
        return [
            'min_age_days' => 'integer',
            'max_age_days' => 'integer',
            'lower_bound' => 'decimal:4',
            'upper_bound' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function labTestParameter(): BelongsTo
    {
        return $this->belongsTo(LabTestParameter::class, 'lab_test_parameter_id');
    }
}

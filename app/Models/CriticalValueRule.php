<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CriticalValueRule extends TenantModel
{
    protected $table = 'critical_value_rules';

    protected $fillable = ['lab_test_parameter_id', 'lower_bound', 'upper_bound', 'status'];

    protected function casts(): array
    {
        return [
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

    public function criticalValueAlerts(): HasMany
    {
        return $this->hasMany(CriticalValueAlert::class, 'critical_value_rule_id');
    }
}

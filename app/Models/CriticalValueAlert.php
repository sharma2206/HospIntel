<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CriticalValueAlert extends TenantModel
{
    protected $table = 'critical_value_alerts';

    protected $fillable = ['lab_result_version_id', 'critical_value_rule_id', 'status', 'acknowledged_at'];

    protected function casts(): array
    {
        return [
            'acknowledged_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function labResultVersion(): BelongsTo
    {
        return $this->belongsTo(LabResultVersion::class, 'lab_result_version_id');
    }

    public function criticalValueRule(): BelongsTo
    {
        return $this->belongsTo(CriticalValueRule::class, 'critical_value_rule_id');
    }
}

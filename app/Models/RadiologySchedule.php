<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RadiologySchedule extends TenantModel
{
    protected $table = 'radiology_schedules';

    protected $fillable = ['radiology_order_id', 'radiology_modality_id', 'starts_at', 'ends_at', 'status'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function radiologyOrder(): BelongsTo
    {
        return $this->belongsTo(RadiologyOrder::class, 'radiology_order_id');
    }

    public function radiologyModality(): BelongsTo
    {
        return $this->belongsTo(RadiologyModality::class, 'radiology_modality_id');
    }
}

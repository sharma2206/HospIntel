<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RadiologyOrder extends TenantModel
{
    protected $table = 'radiology_orders';

    protected $fillable = ['encounter_id', 'service_id', 'status', 'ordered_at'];

    protected function casts(): array
    {
        return [
            'ordered_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function radiologySchedules(): HasMany
    {
        return $this->hasMany(RadiologySchedule::class, 'radiology_order_id');
    }

    public function radiologyReports(): HasMany
    {
        return $this->hasMany(RadiologyReport::class, 'radiology_order_id');
    }

    public function dicomStudies(): HasMany
    {
        return $this->hasMany(DicomStudy::class, 'radiology_order_id');
    }
}

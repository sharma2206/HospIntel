<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RadiologyModality extends TenantModel
{
    protected $table = 'radiology_modalities';

    protected $fillable = ['facility_id', 'code', 'name', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function radiologySchedules(): HasMany
    {
        return $this->hasMany(RadiologySchedule::class, 'radiology_modality_id');
    }
}

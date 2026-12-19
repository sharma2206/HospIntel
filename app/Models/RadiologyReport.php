<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RadiologyReport extends TenantModel
{
    protected $table = 'radiology_reports';

    protected $fillable = ['radiology_order_id', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function radiologyOrder(): BelongsTo
    {
        return $this->belongsTo(RadiologyOrder::class, 'radiology_order_id');
    }

    public function radiologyReportVersions(): HasMany
    {
        return $this->hasMany(RadiologyReportVersion::class, 'radiology_report_id');
    }
}

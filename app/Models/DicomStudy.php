<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DicomStudy extends TenantModel
{
    protected $table = 'dicom_studies';

    protected $fillable = ['radiology_order_id', 'study_instance_uid', 'storage_reference'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function radiologyOrder(): BelongsTo
    {
        return $this->belongsTo(RadiologyOrder::class, 'radiology_order_id');
    }
}

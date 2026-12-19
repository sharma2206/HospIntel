<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends TenantModel
{
    protected $table = 'services';

    protected $fillable = ['service_category_id', 'department_id', 'code', 'name', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function serviceCategory(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function tariffItems(): HasMany
    {
        return $this->hasMany(TariffItem::class, 'service_id');
    }

    public function packageItems(): HasMany
    {
        return $this->hasMany(PackageItem::class, 'service_id');
    }

    public function clinicalOrderItems(): HasMany
    {
        return $this->hasMany(ClinicalOrderItem::class, 'service_id');
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'service_id');
    }

    public function labTests(): HasMany
    {
        return $this->hasMany(LabTest::class, 'service_id');
    }

    public function radiologyOrders(): HasMany
    {
        return $this->hasMany(RadiologyOrder::class, 'service_id');
    }
}

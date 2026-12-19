<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends TenantModel
{
    use SoftDeletes;

    protected $table = 'organizations';

    protected $fillable = ['name', 'code', 'organization_type', 'legal_name', 'registration_number', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function organizationalUnits(): HasMany
    {
        return $this->hasMany(OrganizationalUnit::class, 'organization_id');
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class, 'organization_id');
    }
}

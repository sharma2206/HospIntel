<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrganizationalUnit extends TenantModel
{
    use SoftDeletes;

    protected $table = 'organizational_units';

    protected $fillable = ['organization_id', 'parent_id', 'name', 'code', 'unit_type', 'sort_order', 'status'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'parent_id');
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class, 'organizational_unit_id');
    }

    public function userOrganizationAccess(): HasMany
    {
        return $this->hasMany(UserOrganizationAccess::class, 'organizational_unit_id');
    }

    public function employeeAssignments(): HasMany
    {
        return $this->hasMany(EmployeeAssignment::class, 'organizational_unit_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends PublicModel
{
    use SoftDeletes;

    protected $table = 'tenants';

    protected $fillable = ['name', 'slug', 'code', 'tenant_type', 'status', 'timezone', 'currency', 'financial_year_start_month'];

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(TenantUser::class);
    }

    protected function casts(): array
    {
        return [
            'financial_year_start_month' => 'integer',
        ];
    }
}

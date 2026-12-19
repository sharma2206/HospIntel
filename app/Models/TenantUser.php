<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TenantUser extends TenantModel
{
    protected $table = 'tenant_users';

    protected $fillable = ['user_id', 'membership_status', 'joined_at'];

    protected function casts(): array
    {
        return [
            'joined_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function userRoles(): HasMany
    {
        return $this->hasMany(UserRole::class, 'tenant_user_id');
    }

    public function userOrganizationAccess(): HasMany
    {
        return $this->hasMany(UserOrganizationAccess::class, 'tenant_user_id');
    }

    public function userDepartmentAccess(): HasMany
    {
        return $this->hasMany(UserDepartmentAccess::class, 'tenant_user_id');
    }
}

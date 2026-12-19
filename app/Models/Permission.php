<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Permission extends PublicModel
{
    protected $table = 'permissions';

    protected $fillable = ['module', 'name', 'code', 'action', 'description'];

    public function rolePermissions(): HasMany
    {
        return $this->hasMany(RolePermission::class, 'permission_id');
    }
}

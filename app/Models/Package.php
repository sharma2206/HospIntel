<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends TenantModel
{
    protected $table = 'packages';

    protected $fillable = ['code', 'name', 'price', 'status'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function packageItems(): HasMany
    {
        return $this->hasMany(PackageItem::class, 'package_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Floor extends TenantModel
{
    protected $table = 'floors';

    protected $fillable = ['building_id', 'code', 'name'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class, 'building_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'floor_id');
    }
}

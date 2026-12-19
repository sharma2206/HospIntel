<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends TenantModel
{
    protected $table = 'locations';

    protected $fillable = ['floor_id', 'code', 'name', 'type'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class, 'floor_id');
    }
}

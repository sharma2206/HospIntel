<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OperationTheatre extends TenantModel
{
    protected $table = 'operation_theatres';

    protected $fillable = ['facility_id', 'code', 'name', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function surgicalCases(): HasMany
    {
        return $this->hasMany(SurgicalCase::class, 'operation_theatre_id');
    }
}

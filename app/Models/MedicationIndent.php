<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicationIndent extends TenantModel
{
    protected $table = 'medication_indents';

    protected $fillable = ['facility_id', 'store_id', 'requested_by', 'status', 'requested_at'];

    protected function casts(): array
    {
        return [
            'requested_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function medicationIndentItems(): HasMany
    {
        return $this->hasMany(MedicationIndentItem::class, 'medication_indent_id');
    }
}

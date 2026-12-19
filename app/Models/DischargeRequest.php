<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DischargeRequest extends TenantModel
{
    protected $table = 'discharge_requests';

    protected $fillable = ['admission_id', 'requested_by', 'status', 'requested_at'];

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

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'admission_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function dischargeClearances(): HasMany
    {
        return $this->hasMany(DischargeClearance::class, 'discharge_request_id');
    }
}

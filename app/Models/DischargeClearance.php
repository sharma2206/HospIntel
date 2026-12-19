<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DischargeClearance extends TenantModel
{
    protected $table = 'discharge_clearances';

    protected $fillable = ['discharge_request_id', 'department_id', 'cleared_by', 'status', 'cleared_at'];

    protected function casts(): array
    {
        return [
            'cleared_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function dischargeRequest(): BelongsTo
    {
        return $this->belongsTo(DischargeRequest::class, 'discharge_request_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function clearedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleared_by');
    }
}

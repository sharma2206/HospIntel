<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QueueToken extends TenantModel
{
    protected $table = 'queue_tokens';

    protected $fillable = ['facility_id', 'appointment_id', 'token_number', 'status', 'issued_at'];

    protected function casts(): array
    {
        return [
            'issued_at' => 'immutable_datetime',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutboxEvent extends TenantModel
{
    protected $table = 'outbox_events';

    protected $fillable = ['event_type', 'aggregate_id', 'payload', 'published_at', 'attempts'];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'published_at' => 'immutable_datetime',
            'attempts' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

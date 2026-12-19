<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DischargeSummary extends TenantModel
{
    protected $table = 'discharge_summaries';

    protected $fillable = ['admission_id', 'author_id', 'version', 'body', 'signed_at'];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
            'signed_at' => 'immutable_datetime',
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

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}

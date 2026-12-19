<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RadiologyReportVersion extends TenantModel
{
    protected $table = 'radiology_report_versions';

    protected $fillable = ['radiology_report_id', 'author_id', 'version', 'body', 'signed_at'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Historical records are append-only.'));
        static::deleting(fn () => throw new \LogicException('Historical records are append-only.'));
    }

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

    public function radiologyReport(): BelongsTo
    {
        return $this->belongsTo(RadiologyReport::class, 'radiology_report_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}

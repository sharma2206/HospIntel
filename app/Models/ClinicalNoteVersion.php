<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalNoteVersion extends TenantModel
{
    protected $table = 'clinical_note_versions';

    protected $fillable = ['clinical_note_id', 'author_id', 'version', 'body', 'signed_at'];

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

    public function clinicalNote(): BelongsTo
    {
        return $this->belongsTo(ClinicalNote::class, 'clinical_note_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}

<?php

namespace App\Models;

use App\Enums\ClinicalNoteStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClinicalNote extends TenantModel
{
    protected $table = 'clinical_notes';

    protected $fillable = ['encounter_id', 'author_id', 'type', 'status'];

    protected function casts(): array
    {
        return [
            'status' => ClinicalNoteStatus::class,
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function clinicalNoteVersions(): HasMany
    {
        return $this->hasMany(ClinicalNoteVersion::class, 'clinical_note_id');
    }
}

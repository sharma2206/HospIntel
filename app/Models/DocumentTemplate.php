<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentTemplate extends TenantModel
{
    protected $table = 'document_templates';

    protected $fillable = ['code', 'name', 'body', 'version'];

    protected function casts(): array
    {
        return [
            'version' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

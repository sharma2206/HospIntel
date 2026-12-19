<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NumberSequence extends TenantModel
{
    protected $table = 'number_sequences';

    protected $fillable = ['facility_id', 'name', 'next_value'];

    protected function casts(): array
    {
        return [
            'next_value' => 'integer',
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
}

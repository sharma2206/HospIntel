<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemSetting extends TenantModel
{
    protected $table = 'system_settings';

    protected $fillable = ['facility_id', 'key', 'value'];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

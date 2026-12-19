<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantSetting extends TenantModel
{
    protected $table = 'tenant_settings';

    protected $fillable = ['setting_group', 'setting_key', 'setting_value', 'value_type', 'is_encrypted'];

    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

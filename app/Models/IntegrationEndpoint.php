<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationEndpoint extends TenantModel
{
    protected $table = 'integration_endpoints';

    protected $fillable = ['code', 'name', 'status', 'configuration'];

    protected function casts(): array
    {
        return [
            'configuration' => 'array',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiCategory extends TenantModel
{
    protected $table = 'kpi_categories';

    protected $fillable = ['name', 'code', 'description', 'sort_order', 'status'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

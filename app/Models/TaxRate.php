<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxRate extends TenantModel
{
    protected $table = 'tax_rates';

    protected $fillable = ['code', 'name', 'rate'];

    protected function casts(): array
    {
        return [
            'rate' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}

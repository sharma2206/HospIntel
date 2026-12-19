<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyReturn extends TenantModel
{
    protected $table = 'pharmacy_returns';

    protected $fillable = ['dispensation_item_id', 'received_by', 'quantity', 'reason', 'idempotency_key'];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function dispensationItem(): BelongsTo
    {
        return $this->belongsTo(DispensationItem::class, 'dispensation_item_id');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}

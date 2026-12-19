<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClaimItem extends TenantModel
{
    protected $table = 'claim_items';

    protected $fillable = ['insurance_claim_id', 'invoice_item_id', 'claimed_amount', 'approved_amount'];

    protected function casts(): array
    {
        return [
            'claimed_amount' => 'decimal:4',
            'approved_amount' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function insuranceClaim(): BelongsTo
    {
        return $this->belongsTo(InsuranceClaim::class, 'insurance_claim_id');
    }

    public function invoiceItem(): BelongsTo
    {
        return $this->belongsTo(InvoiceItem::class, 'invoice_item_id');
    }
}

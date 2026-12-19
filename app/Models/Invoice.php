<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends TenantModel
{
    protected $table = 'invoices';

    protected $fillable = ['facility_id', 'patient_id', 'encounter_id', 'number', 'status', 'currency', 'total', 'idempotency_key'];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
            'total' => 'decimal:4',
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

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    public function invoiceStatusHistories(): HasMany
    {
        return $this->hasMany(InvoiceStatusHistory::class, 'invoice_id');
    }

    public function paymentAllocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class, 'invoice_id');
    }

    public function creditNotes(): HasMany
    {
        return $this->hasMany(CreditNote::class, 'invoice_id');
    }

    public function discountRequests(): HasMany
    {
        return $this->hasMany(DiscountRequest::class, 'invoice_id');
    }

    public function billingAdjustments(): HasMany
    {
        return $this->hasMany(BillingAdjustment::class, 'invoice_id');
    }

    public function insuranceClaims(): HasMany
    {
        return $this->hasMany(InsuranceClaim::class, 'invoice_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends TenantModel
{
    protected $table = 'stores';

    protected $fillable = ['facility_id', 'code', 'name', 'status'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function stockBalances(): HasMany
    {
        return $this->hasMany(StockBalance::class, 'store_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'store_id');
    }

    public function medicationIndents(): HasMany
    {
        return $this->hasMany(MedicationIndent::class, 'store_id');
    }

    public function dispensations(): HasMany
    {
        return $this->hasMany(Dispensation::class, 'store_id');
    }

    public function goodsReceipts(): HasMany
    {
        return $this->hasMany(GoodsReceipt::class, 'store_id');
    }

    public function stockTransfersFromStoreId(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'from_store_id');
    }

    public function stockTransfersToStoreId(): HasMany
    {
        return $this->hasMany(StockTransfer::class, 'to_store_id');
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class, 'store_id');
    }
}

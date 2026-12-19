<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineBatch extends TenantModel
{
    protected $table = 'medicine_batches';

    protected $fillable = ['medicine_id', 'batch_number', 'expiry_date', 'manufacture_date'];

    protected function casts(): array
    {
        return [
            'expiry_date' => 'immutable_date',
            'manufacture_date' => 'immutable_date',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'medicine_batch_id');
    }

    public function dispensationItems(): HasMany
    {
        return $this->hasMany(DispensationItem::class, 'medicine_batch_id');
    }

    public function goodsReceiptItems(): HasMany
    {
        return $this->hasMany(GoodsReceiptItem::class, 'medicine_batch_id');
    }

    public function stockTransferItems(): HasMany
    {
        return $this->hasMany(StockTransferItem::class, 'medicine_batch_id');
    }
}

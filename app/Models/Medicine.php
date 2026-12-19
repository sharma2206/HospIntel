<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends TenantModel
{
    protected $table = 'medicines';

    protected $fillable = ['item_id', 'medicine_generic_id', 'strength', 'dosage_form'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function medicineGeneric(): BelongsTo
    {
        return $this->belongsTo(MedicineGeneric::class, 'medicine_generic_id');
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class, 'medicine_id');
    }

    public function medicineBatches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class, 'medicine_id');
    }

    public function medicationIndentItems(): HasMany
    {
        return $this->hasMany(MedicationIndentItem::class, 'medicine_id');
    }
}

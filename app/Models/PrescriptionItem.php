<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PrescriptionItem extends TenantModel
{
    protected $table = 'prescription_items';

    protected $fillable = ['prescription_id', 'medicine_id', 'dose', 'route', 'frequency', 'duration_days', 'quantity'];

    protected function casts(): array
    {
        return [
            'duration_days' => 'integer',
            'quantity' => 'decimal:4',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class, 'prescription_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function medicationAdministrations(): HasMany
    {
        return $this->hasMany(MedicationAdministration::class, 'prescription_item_id');
    }

    public function dispensationItems(): HasMany
    {
        return $this->hasMany(DispensationItem::class, 'prescription_item_id');
    }
}

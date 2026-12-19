<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationAdministration extends TenantModel
{
    protected $table = 'medication_administrations';

    protected $fillable = ['prescription_item_id', 'administered_by', 'dose', 'administered_at', 'status'];

    protected function casts(): array
    {
        return [
            'administered_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function prescriptionItem(): BelongsTo
    {
        return $this->belongsTo(PrescriptionItem::class, 'prescription_item_id');
    }

    public function administeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administered_by');
    }
}

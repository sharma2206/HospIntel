<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationIndentItem extends TenantModel
{
    protected $table = 'medication_indent_items';

    protected $fillable = ['medication_indent_id', 'medicine_id', 'quantity'];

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

    public function medicationIndent(): BelongsTo
    {
        return $this->belongsTo(MedicationIndent::class, 'medication_indent_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }
}

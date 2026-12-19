<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MedicineGeneric extends TenantModel
{
    protected $table = 'medicine_generics';

    protected $fillable = ['name'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function medicines(): HasMany
    {
        return $this->hasMany(Medicine::class, 'medicine_generic_id');
    }
}

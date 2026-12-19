<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BedAllocation extends TenantModel
{
    protected $table = 'bed_allocations';

    protected $fillable = ['admission_id', 'bed_id', 'allocated_at', 'released_at'];

    protected function casts(): array
    {
        return [
            'allocated_at' => 'immutable_datetime',
            'released_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'admission_id');
    }

    public function bed(): BelongsTo
    {
        return $this->belongsTo(Bed::class, 'bed_id');
    }
}

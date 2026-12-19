<?php

namespace App\Models;

use App\Enums\BedStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bed extends TenantModel
{
    protected $table = 'beds';

    protected $fillable = ['room_id', 'code', 'status'];

    protected function casts(): array
    {
        return [
            'status' => BedStatus::class,
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function bedAllocations(): HasMany
    {
        return $this->hasMany(BedAllocation::class, 'bed_id');
    }

    public function bedTransfersFromBedId(): HasMany
    {
        return $this->hasMany(BedTransfer::class, 'from_bed_id');
    }

    public function bedTransfersToBedId(): HasMany
    {
        return $this->hasMany(BedTransfer::class, 'to_bed_id');
    }
}

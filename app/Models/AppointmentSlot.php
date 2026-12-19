<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AppointmentSlot extends TenantModel
{
    protected $table = 'appointment_slots';

    protected $fillable = ['practitioner_schedule_id', 'starts_at', 'ends_at', 'capacity'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'capacity' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function practitionerSchedule(): BelongsTo
    {
        return $this->belongsTo(PractitionerSchedule::class, 'practitioner_schedule_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'appointment_slot_id');
    }
}

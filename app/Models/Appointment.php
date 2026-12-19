<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends TenantModel
{
    protected $table = 'appointments';

    protected $fillable = ['facility_id', 'patient_id', 'doctor_id', 'appointment_slot_id', 'status', 'reason', 'booked_at'];

    protected function casts(): array
    {
        return [
            'status' => AppointmentStatus::class,
            'booked_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function appointmentSlot(): BelongsTo
    {
        return $this->belongsTo(AppointmentSlot::class, 'appointment_slot_id');
    }

    public function queueTokens(): HasMany
    {
        return $this->hasMany(QueueToken::class, 'appointment_id');
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class, 'appointment_id');
    }
}

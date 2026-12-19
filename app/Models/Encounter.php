<?php

namespace App\Models;

use App\Enums\EncounterStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Encounter extends TenantModel
{
    protected $table = 'encounters';

    protected $fillable = ['facility_id', 'patient_id', 'doctor_id', 'department_id', 'appointment_id', 'type', 'status', 'started_at', 'ended_at'];

    protected function casts(): array
    {
        return [
            'status' => EncounterStatus::class,
            'started_at' => 'immutable_datetime',
            'ended_at' => 'immutable_datetime',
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

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    public function encounterStatusHistories(): HasMany
    {
        return $this->hasMany(EncounterStatusHistory::class, 'encounter_id');
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class, 'encounter_id');
    }

    public function clinicalNotes(): HasMany
    {
        return $this->hasMany(ClinicalNote::class, 'encounter_id');
    }

    public function diagnoses(): HasMany
    {
        return $this->hasMany(Diagnosis::class, 'encounter_id');
    }

    public function clinicalOrders(): HasMany
    {
        return $this->hasMany(ClinicalOrder::class, 'encounter_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'encounter_id');
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class, 'encounter_id');
    }

    public function emergencyEncounters(): HasMany
    {
        return $this->hasMany(EmergencyEncounter::class, 'encounter_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'encounter_id');
    }

    public function labOrders(): HasMany
    {
        return $this->hasMany(LabOrder::class, 'encounter_id');
    }

    public function radiologyOrders(): HasMany
    {
        return $this->hasMany(RadiologyOrder::class, 'encounter_id');
    }

    public function surgicalCases(): HasMany
    {
        return $this->hasMany(SurgicalCase::class, 'encounter_id');
    }

    public function medicalRecordDocuments(): HasMany
    {
        return $this->hasMany(MedicalRecordDocument::class, 'encounter_id');
    }
}

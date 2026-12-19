<?php

namespace App\Models;

use App\Enums\PatientStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends TenantModel
{
    protected $table = 'patients';

    protected $fillable = ['facility_id', 'uhid', 'given_name', 'family_name', 'birth_date', 'sex', 'status'];

    protected function casts(): array
    {
        return [
            'status' => PatientStatus::class,
            'birth_date' => 'immutable_date',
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

    public function patientIdentifiers(): HasMany
    {
        return $this->hasMany(PatientIdentifier::class, 'patient_id');
    }

    public function patientAddresses(): HasMany
    {
        return $this->hasMany(PatientAddress::class, 'patient_id');
    }

    public function patientContacts(): HasMany
    {
        return $this->hasMany(PatientContact::class, 'patient_id');
    }

    public function patientConsents(): HasMany
    {
        return $this->hasMany(PatientConsent::class, 'patient_id');
    }

    public function patientAllergies(): HasMany
    {
        return $this->hasMany(PatientAllergy::class, 'patient_id');
    }

    public function patientMedicalHistories(): HasMany
    {
        return $this->hasMany(PatientMedicalHistory::class, 'patient_id');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class, 'patient_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'patient_id');
    }

    public function patientAdvances(): HasMany
    {
        return $this->hasMany(PatientAdvance::class, 'patient_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'patient_id');
    }

    public function medicalRecordDocuments(): HasMany
    {
        return $this->hasMany(MedicalRecordDocument::class, 'patient_id');
    }
}

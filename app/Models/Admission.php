<?php

namespace App\Models;

use App\Enums\AdmissionStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Admission extends TenantModel
{
    protected $table = 'admissions';

    protected $fillable = ['facility_id', 'encounter_id', 'status', 'admitted_at', 'discharged_at'];

    protected function casts(): array
    {
        return [
            'status' => AdmissionStatus::class,
            'admitted_at' => 'immutable_datetime',
            'discharged_at' => 'immutable_datetime',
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

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class, 'encounter_id');
    }

    public function bedAllocations(): HasMany
    {
        return $this->hasMany(BedAllocation::class, 'admission_id');
    }

    public function bedTransfers(): HasMany
    {
        return $this->hasMany(BedTransfer::class, 'admission_id');
    }

    public function admissionStatusHistories(): HasMany
    {
        return $this->hasMany(AdmissionStatusHistory::class, 'admission_id');
    }

    public function nursingAssessments(): HasMany
    {
        return $this->hasMany(NursingAssessment::class, 'admission_id');
    }

    public function nursingNotes(): HasMany
    {
        return $this->hasMany(NursingNote::class, 'admission_id');
    }

    public function dischargeRequests(): HasMany
    {
        return $this->hasMany(DischargeRequest::class, 'admission_id');
    }

    public function dischargeSummaries(): HasMany
    {
        return $this->hasMany(DischargeSummary::class, 'admission_id');
    }
}
